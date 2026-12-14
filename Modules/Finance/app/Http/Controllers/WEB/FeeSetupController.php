<?php

namespace Modules\Finance\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use Modules\Academic\Models\StudentGroup;
use Modules\Academic\Models\StudentCategory;
use Modules\Accounting\Models\AccountingFund;
use Modules\Accounting\Models\AccountingLedger;
use Modules\Finance\Models\FeeHead;
use Modules\Finance\Models\FeeItem;
use Modules\Finance\Models\FeePlan;
use Modules\Finance\Models\FeePlanItem;
use Modules\Finance\Models\FeeWaiver;
use RealRashid\SweetAlert\Facades\Alert;

/**
 * One setup screen for the whole fee structure: items, class plans, waivers.
 */
class FeeSetupController extends Controller
{
    public function index(): View|Factory
    {
        $sessionId = (int) get_option('academic_year');

        return view('finance::fee_setup.index', [
            'sessionId' => $sessionId,
            'items' => FeeItem::orderBy('sort_order')->orderBy('name')->get(),
            'plans' => FeePlan::where('session_id', $sessionId)->orderByDesc('id')->get(),
            'waivers' => FeeWaiver::where('session_id', $sessionId)->with(['student', 'feeItem'])->latest()->get(),
            'classes' => DB::table('classes')
                ->where('institute_id', get_institute_id())
                ->where('branch_id', get_branch_id())
                ->orderBy('class_name')
                ->get(),
            'sections' => DB::table('sections')
                ->where('institute_id', get_institute_id())
                ->where('branch_id', get_branch_id())
                ->orderBy('section_name')
                ->get(),
            'groups' => StudentGroup::orderBy('group_name')->get(),
            'categories' => StudentCategory::orderBy('name')->get(),
            'ledgers' => AccountingLedger::instituteBranch()->get(),
            'funds' => AccountingFund::instituteBranch()->get(),
            'feeHeads' => FeeHead::orderBy('serial')->get(),
            'students' => DB::table('students')
                ->join('student_sessions', 'student_sessions.student_id', '=', 'students.id')
                ->where('student_sessions.session_id', $sessionId)
                ->where('students.institute_id', get_institute_id())
                ->where('students.branch_id', get_branch_id())
                ->select('students.id', 'students.first_name', 'students.last_name', 'student_sessions.roll')
                ->orderBy('students.first_name')
                ->limit(3000)
                ->get(),
        ]);
    }

    public function storeItem(Request $request): Redirector|RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:191',
            'type' => 'required|in:monthly,one_time',
            'amount' => 'required|numeric|min:0',
            'due_day' => 'required|integer|min:1|max:31',
            'fine_amount' => 'nullable|numeric|min:0',
            'fine_type' => 'required|in:none,flat',
            'fee_head_id' => 'nullable|exists:fee_heads,id',
            'ledger_id' => 'nullable|exists:accounting_ledgers,id',
            'fund_id' => 'nullable|exists:accounting_funds,id',
        ]);

        $data['fine_amount'] = $data['fine_amount'] ?? 0;
        $data['status'] = true;
        $data['sort_order'] = (int) FeeItem::max('sort_order') + 1;

        FeeItem::create($data);

        Alert::toast(_lang('Fee item saved.'), 'success');

        return redirect()->route('fee-setup.index');
    }

    public function updateItem(Request $request, int $id): Redirector|RedirectResponse
    {
        $item = FeeItem::find($id);

        if (! $item) {
            Alert::error(_lang('Fee item not found.'));

            return redirect()->route('fee-setup.index');
        }

        $data = $request->validate([
            'name' => 'required|string|max:191',
            'type' => 'required|in:monthly,one_time',
            'amount' => 'required|numeric|min:0',
            'due_day' => 'required|integer|min:1|max:31',
            'fine_amount' => 'nullable|numeric|min:0',
            'fine_type' => 'required|in:none,flat',
            'fee_head_id' => 'nullable|exists:fee_heads,id',
            'ledger_id' => 'nullable|exists:accounting_ledgers,id',
            'fund_id' => 'nullable|exists:accounting_funds,id',
            'status' => 'nullable|boolean',
        ]);

        $data['fine_amount'] = $data['fine_amount'] ?? 0;
        $data['status'] = $request->boolean('status');

        $item->update($data);

        Alert::toast(_lang('Fee item updated.'), 'success');

        return redirect()->route('fee-setup.index');
    }

    public function destroyItem(int $id): Redirector|RedirectResponse
    {
        $item = FeeItem::find($id);

        if ($item) {
            // Keep history readable: deactivate instead of deleting a used item.
            if (FeePlanItem::where('fee_item_id', $id)->exists()) {
                $item->update(['status' => false]);
                Alert::toast(_lang('Fee item is used by a plan, so it was disabled instead of deleted.'), 'warning');

                return redirect()->route('fee-setup.index');
            }

            $item->delete();
            Alert::toast(_lang('Fee item deleted.'), 'success');
        }

        return redirect()->route('fee-setup.index');
    }

    public function storePlan(Request $request): Redirector|RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:191',
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'nullable|exists:sections,id',
            'group_id' => 'nullable|exists:student_groups,id',
            'student_category_id' => 'nullable|exists:student_categories,id',
        ]);

        $data['session_id'] = (int) get_option('academic_year');
        $data['status'] = true;

        FeePlan::create($data);

        Alert::toast(_lang('Fee plan saved.'), 'success');

        return redirect()->route('fee-setup.index');
    }

    public function destroyPlan(int $id): Redirector|RedirectResponse
    {
        $plan = FeePlan::find($id);

        if ($plan) {
            $plan->items()->delete();
            $plan->delete();
            Alert::toast(_lang('Fee plan deleted.'), 'success');
        }

        return redirect()->route('fee-setup.index');
    }

    public function planItems(int $id): View|Factory|Redirector|RedirectResponse
    {
        $plan = FeePlan::find($id);

        if (! $plan) {
            Alert::error(_lang('Fee plan not found.'));

            return redirect()->route('fee-setup.index');
        }

        return view('finance::fee_setup.plan_items', [
            'plan' => $plan,
            'items' => FeeItem::orderBy('sort_order')->orderBy('name')->get(),
            'planItems' => FeePlanItem::where('fee_plan_id', $plan->id)->get()->keyBy('fee_item_id'),
        ]);
    }

    public function savePlanItems(Request $request, int $id): Redirector|RedirectResponse
    {
        $plan = FeePlan::find($id);

        if (! $plan) {
            Alert::error(_lang('Fee plan not found.'));

            return redirect()->route('fee-setup.index');
        }

        $amounts = (array) $request->input('amount', []);
        $optional = (array) $request->input('optional', []);
        $saved = 0;

        foreach ($amounts as $feeItemId => $amount) {
            $feeItemId = (int) $feeItemId;

            if (! FeeItem::where('id', $feeItemId)->exists()) {
                continue;
            }

            if ($amount === null || $amount === '') {
                FeePlanItem::where('fee_plan_id', $plan->id)->where('fee_item_id', $feeItemId)->delete();

                continue;
            }

            FeePlanItem::updateOrCreate(
                ['fee_plan_id' => $plan->id, 'fee_item_id' => $feeItemId],
                [
                    'amount' => round((float) $amount, 2),
                    'is_optional' => ! empty($optional[$feeItemId]),
                ]
            );

            $saved++;
        }

        Alert::toast(_lang('Plan items saved').' ('.$saved.')', 'success');

        return redirect()->route('fee-setup.plan-items', $plan->id);
    }

    public function storeWaiver(Request $request): Redirector|RedirectResponse
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'fee_item_id' => 'nullable|exists:fee_items,id',
            'type' => 'required|in:amount,percent',
            'value' => 'required|numeric|min:0',
            'reason' => 'nullable|string|max:191',
        ]);

        $data['session_id'] = (int) get_option('academic_year');
        $data['status'] = true;

        FeeWaiver::create($data);

        Alert::toast(_lang('Waiver saved.'), 'success');

        return redirect()->route('fee-setup.index');
    }

    public function destroyWaiver(int $id): Redirector|RedirectResponse
    {
        FeeWaiver::where('id', $id)->delete();

        Alert::toast(_lang('Waiver deleted.'), 'success');

        return redirect()->route('fee-setup.index');
    }
}
