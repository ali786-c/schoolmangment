<?php
namespace Modules\Finance\Http\Controllers\WEB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RealRashid\SweetAlert\Facades\Alert;

/**
 * Easy Fee Setup: one grid screen over the existing fee system.
 * Save creates/updates fee_items + one fee_plan per class + fee_plan_items,
 * so Fee Invoices generation and Collect Payment work unchanged.
 * Tuition (monthly), Admission and Annual/Exam (one_time) go into the plan.
 * Transport, Madrasa and Academy are saved as optional plan items: they are
 * NOT charged to every student automatically, because only some students use
 * them. FeeBillingService skips optional items during generation; assign
 * them per student before charging.
 */
class EasyFeeSetupController extends Controller
{
    private array $columns = [
        'tuition_fee'   => ['Monthly Tuition', 'monthly', false],
        'admission_fee' => ['Admission Fee', 'one_time', false],
        'annual_fee'    => ['Annual / Exam Fee', 'one_time', false],
        'transport_fee' => ['Transport Fee', 'monthly', true],
        'madrasa_fee'   => ['Madrasa Fee', 'monthly', true],
        'academy_fee'   => ['Academy Fee', 'monthly', true],
    ];

    public function index()
    {
        $classes = DB::table('classes')->where('institute_id', get_institute_id())
            ->orderBy('id')->get();
        $saved = Schema::hasTable('easy_fee_setups')
            ? DB::table('easy_fee_setups')->where('institute_id', get_institute_id())->get()->keyBy('class_id')
            : collect();
        return view('finance::easy_fee_setup.index', [
            'classes' => $classes,
            'saved' => $saved,
            'orphanPercent' => (float) (get_option('orphan_concession_percent') ?: 0),
            'disabledPercent' => (float) (get_option('disabled_concession_percent') ?: 0),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'fees' => 'array',
            'fees.*.*' => 'nullable|numeric|min:0',
            'orphan_concession_percent' => 'nullable|numeric|min:0|max:100',
            'disabled_concession_percent' => 'nullable|numeric|min:0|max:100',
        ]);
        $instituteId = get_institute_id();
        $branchId = get_branch_id();
        $sessionId = (int) get_option('academic_year');
        $classes = DB::table('classes')->where('institute_id', $instituteId)->orderBy('id')->get();

        DB::transaction(function () use ($request, $instituteId, $branchId, $sessionId, $classes) {
            // Fee items (shared, one per column)
            $itemIds = [];
            foreach ($this->columns as $col => [$name, $type, $optional]) {
                $item = DB::table('fee_items')->where('institute_id', $instituteId)->where('name', $name)->first();
                if ($item) {
                    DB::table('fee_items')->where('id', $item->id)->update(['type' => $type, 'status' => 1, 'updated_at' => now()]);
                    $itemIds[$col] = $item->id;
                } else {
                    $itemIds[$col] = DB::table('fee_items')->insertGetId([
                        'institute_id' => $instituteId, 'branch_id' => $branchId,
                        'name' => $name, 'type' => $type, 'amount' => 0,
                        'due_day' => 10, 'fine_amount' => 0, 'fine_type' => 'none',
                        'sort_order' => count($itemIds) + 1, 'status' => 1,
                        'created_at' => now(), 'updated_at' => now(),
                    ]);
                }
            }

            $sort = 0;
            foreach ($classes as $class) {
                $row = (array) $request->input('fees.'.$class->id, []);
                $values = [];
                foreach ($this->columns as $col => $meta) {
                    $values[$col] = round((float) ($row[$col] ?? 0), 2);
                }
                DB::table('easy_fee_setups')->updateOrInsert(
                    ['institute_id' => $instituteId, 'class_id' => $class->id],
                    $values + ['branch_id' => $branchId, 'created_at' => now(), 'updated_at' => now()]
                );

                // One plan per class for the current session
                $plan = DB::table('fee_plans')->where('institute_id', $instituteId)
                    ->where('session_id', $sessionId)->where('class_id', $class->id)
                    ->whereNull('section_id')->whereNull('group_id')->whereNull('student_category_id')->first();
                if ($plan) {
                    $planId = $plan->id;
                    DB::table('fee_plans')->where('id', $planId)->update(['status' => 1, 'updated_at' => now()]);
                } else {
                    $planId = DB::table('fee_plans')->insertGetId([
                        'institute_id' => $instituteId, 'branch_id' => $branchId,
                        'name' => $class->class_name.' Fee Plan', 'session_id' => $sessionId,
                        'class_id' => $class->id, 'status' => 1,
                        'created_at' => now(), 'updated_at' => now(),
                    ]);
                }
                foreach ($this->columns as $col => [$name, $type, $optional]) {
                    if ($values[$col] > 0) {
                        DB::table('fee_plan_items')->updateOrInsert(
                            ['fee_plan_id' => $planId, 'fee_item_id' => $itemIds[$col]],
                            ['institute_id' => $instituteId, 'branch_id' => $branchId,
                             'amount' => $values[$col], 'is_optional' => $optional ? 1 : 0,
                             'created_at' => now(), 'updated_at' => now()]
                        );
                    } else {
                        DB::table('fee_plan_items')->where('fee_plan_id', $planId)
                            ->where('fee_item_id', $itemIds[$col])->delete();
                    }
                }

                // Website fee structure sync (School monthly tuition)
                $sort++;
                if (Schema::hasTable('fee_structures')) {
                    if ($values['tuition_fee'] > 0) {
                        DB::table('fee_structures')->updateOrInsert(
                            ['institute_id' => $instituteId, 'category' => 'School', 'class_name' => $class->class_name],
                            ['amount' => $values['tuition_fee'], 'period' => 'Monthly', 'sort' => $sort,
                             'created_at' => now(), 'updated_at' => now()]
                        );
                    } else {
                        DB::table('fee_structures')->where('institute_id', $instituteId)
                            ->where('category', 'School')->where('class_name', $class->class_name)->delete();
                    }
                }
            }

            // Madrasa / Academy website entries (highest class amount as the shown fee)
            if (Schema::hasTable('fee_structures')) {
                foreach (['Madrasa' => 'madrasa_fee', 'Academy' => 'academy_fee'] as $category => $col) {
                    $amount = collect($request->input('fees', []))->max(fn ($r) => (float) ($r[$col] ?? 0));
                    if ($amount > 0) {
                        DB::table('fee_structures')->updateOrInsert(
                            ['institute_id' => $instituteId, 'category' => $category, 'class_name' => $category.' Monthly Fee'],
                            ['amount' => $amount, 'period' => 'Monthly', 'sort' => 900,
                             'created_at' => now(), 'updated_at' => now()]
                        );
                    }
                }
            }

            // Concession settings + waivers for orphan / disabled students
            foreach (['orphan_concession_percent', 'disabled_concession_percent'] as $key) {
                DB::table('settings')->updateOrInsert(
                    ['institute_id' => $instituteId, 'branch_id' => $branchId, 'name' => $key],
                    ['value' => (string) (float) $request->input($key, 0), 'created_at' => now(), 'updated_at' => now()]
                );
            }
            if (Schema::hasColumn('students', 'is_orphan')) {
                $this->syncConcessionWaivers($instituteId, $branchId, $sessionId,
                    (float) $request->input('orphan_concession_percent', 0),
                    (float) $request->input('disabled_concession_percent', 0));
            }
        });
        if (function_exists('settings_map')) settings_map(true);
        Alert::toast('Easy Fee Setup saved. Fees are ready for Fee Invoices and the website Fee Structure page.', 'success');
        return redirect()->route('easy-fee-setup.index');
    }

    private function syncConcessionWaivers($instituteId, $branchId, $sessionId, float $orphanPct, float $disabledPct): void
    {
        $students = DB::table('students')->where('institute_id', $instituteId)
            ->where(fn ($q) => $q->where('is_orphan', 1)->orWhere('is_disabled', 1))->get();
        foreach ($students as $student) {
            $pct = max($student->is_orphan ? $orphanPct : 0, $student->is_disabled ? $disabledPct : 0);
            $reason = $student->is_orphan ? 'Orphan concession' : 'Disabled concession';
            if ($pct > 0) {
                DB::table('fee_waivers')->updateOrInsert(
                    ['student_id' => $student->id, 'session_id' => $sessionId, 'fee_item_id' => null, 'reason' => $reason],
                    ['institute_id' => $instituteId, 'branch_id' => $branchId,
                     'type' => 'percent', 'value' => $pct, 'status' => 1,
                     'created_at' => now(), 'updated_at' => now()]
                );
            } else {
                DB::table('fee_waivers')->where('student_id', $student->id)
                    ->where('session_id', $sessionId)->where('reason', $reason)->delete();
            }
        }
    }
}
