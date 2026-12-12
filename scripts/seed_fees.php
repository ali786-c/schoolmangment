<?php

/**
 * Fee configuration seeder for the School ERP.
 * Run: php scripts/seed_fees.php
 *
 * Wires up the Finance module so Smart Collection actually calculates amounts:
 *   1. fee_maps + fee_map_fee_sub_head + fee_map_fund  (head -> sub heads, ledger, fund)
 *   2. fees                                            (class/section wise amount + fine)
 *   3. fee_date_configs                                (payable window per sub head -> late fine)
 *
 * Idempotent: existing mappings / amounts are left untouched.
 */

use Illuminate\Support\Facades\DB;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$instituteId = 1;
$branchId = 1;

$sessionId = (int) (DB::table('settings')
    ->where('institute_id', $instituteId)
    ->where('branch_id', $branchId)
    ->where('name', 'academic_year')
    ->value('value') ?: 1);

$now = now();

echo "Seeding fees for institute {$instituteId}, branch {$branchId}, session {$sessionId}\n";

$categoryId = DB::table('student_categories')->where('name', 'General')->value('id') ?: 1;
$fundId = DB::table('accounting_funds')->where('institute_id', $instituteId)->value('id') ?: 1;

// ------------------------------------------------------------------ Fee maps
// fee_head name => [sub head ids, ledger name]
$mapPlan = [
    'Tuition Fees' => [range(2, 13), 'Tuition Fees Collection'],          // January..December
    'Session Charge' => [[14], 'Session Charge Collection'],
    'Admission Fees' => [[1], 'Admission Fees Collection'],
    'College Examination Fees' => [[15, 16, 17, 18], 'Exam Fees Collection'],
];

$mappedHeads = [];

foreach ($mapPlan as $headName => [$subHeadIds, $ledgerName]) {
    $headId = DB::table('fee_heads')
        ->where('institute_id', $instituteId)
        ->where('branch_id', $branchId)
        ->where('name', $headName)
        ->value('id');

    if (! $headId) {
        echo "  ! fee head not found: {$headName}\n";

        continue;
    }

    $ledgerId = DB::table('accounting_ledgers')
        ->where('institute_id', $instituteId)
        ->where('ledger_name', $ledgerName)
        ->value('id');

    $mapId = DB::table('fee_maps')
        ->where('institute_id', $instituteId)
        ->where('branch_id', $branchId)
        ->where('fee_head_id', $headId)
        ->where('type', 'fee')
        ->value('id');

    if (! $mapId) {
        $mapId = DB::table('fee_maps')->insertGetId([
            'institute_id' => $instituteId,
            'branch_id' => $branchId,
            'fee_head_id' => $headId,
            'ledger_id' => $ledgerId,
            'type' => 'fee',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    } else {
        DB::table('fee_maps')->where('id', $mapId)->update(['ledger_id' => $ledgerId, 'updated_at' => $now]);
    }

    foreach ($subHeadIds as $subHeadId) {
        $exists = DB::table('fee_map_fee_sub_head')
            ->where('fee_map_id', $mapId)
            ->where('fee_sub_head_id', $subHeadId)
            ->exists();

        if (! $exists) {
            DB::table('fee_map_fee_sub_head')->insert([
                'fee_map_id' => $mapId,
                'fee_head_id' => $headId,
                'fee_sub_head_id' => $subHeadId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    if (! DB::table('fee_map_fund')->where('fee_map_id', $mapId)->where('fund_id', $fundId)->exists()) {
        DB::table('fee_map_fund')->insert([
            'fee_map_id' => $mapId,
            'fund_id' => $fundId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    $mappedHeads[$headName] = $headId;
    echo "  mapped {$headName} -> ".count($subHeadIds)." sub heads\n";
}

// ------------------------------------------------------- Amount configuration
// per class base amount; total = amount x number of mapped sub heads
$amountPlan = [
    'Tuition Fees' => [300, 20],             // 300/month, 20 late fine
    'Session Charge' => [1000, 0],
    'Admission Fees' => [500, 0],
    'College Examination Fees' => [100, 10],
];

$classes = DB::table('classes')
    ->where('institute_id', $instituteId)
    ->where('branch_id', $branchId)
    ->orderBy('id')
    ->get();

$created = 0;

foreach ($classes as $index => $class) {
    $sections = DB::table('sections')
        ->where('institute_id', $instituteId)
        ->where('branch_id', $branchId)
        ->where('class_id', $class->id)
        ->orderBy('id')
        ->get();

    foreach ($sections as $section) {
        foreach ($amountPlan as $headName => [$base, $fine]) {
            if (! isset($mappedHeads[$headName])) {
                continue;
            }

            $headId = $mappedHeads[$headName];

            $exists = DB::table('fees')
                ->where('institute_id', $instituteId)
                ->where('branch_id', $branchId)
                ->where('session_id', $sessionId)
                ->where('class_id', $class->id)
                ->where('section_id', $section->id)
                ->where('fee_head_id', $headId)
                ->where('student_category_id', $categoryId)
                ->exists();

            if ($exists) {
                continue;
            }

            DB::table('fees')->insert([
                'institute_id' => $instituteId,
                'branch_id' => $branchId,
                'session_id' => $sessionId,
                'class_id' => $class->id,
                'section_id' => $section->id,
                'group_id' => null,
                'student_category_id' => $categoryId,
                'fee_head_id' => $headId,
                'fee_amount' => $base + ($index * 100),
                'fine_amount' => $fine,
                'fund_id' => $fundId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $created++;
        }
    }
}

echo "  amount config rows created: {$created}\n";

// ------------------------------------------------------------- Date configs
$year = (int) date('Y');
$month = (int) date('m');

$datePlan = [];

// Tuition months: Jan .. current month are payable up to the 10th (so the ones
// already past that date collect a late fine); later months stay open.
for ($m = 1; $m <= 12; $m++) {
    $subHeadId = $m + 1; // January = sub head 2
    $endDay = ($m < $month) ? 10 : 20;
    $datePlan[$subHeadId] = [
        sprintf('%04d-%02d-01', $year, $m),
        sprintf('%04d-%02d-%02d', $year, $m, $endDay),
    ];
}

$datePlan[1] = [$year.'-01-01', $year.'-12-31'];   // Admission Fee
$datePlan[14] = [$year.'-01-01', $year.'-12-31'];  // Session Charge
foreach ([15, 16, 17, 18] as $subHeadId) {
    $datePlan[$subHeadId] = [$year.'-12-01', $year.'-12-25']; // Exams: still open
}

$dateCount = 0;

foreach ($datePlan as $subHeadId => [$start, $end]) {
    $exists = DB::table('fee_date_configs')
        ->where('institute_id', $instituteId)
        ->where('branch_id', $branchId)
        ->where('fee_sub_head_id', $subHeadId)
        ->exists();

    if ($exists) {
        continue;
    }

    DB::table('fee_date_configs')->insert([
        'institute_id' => $instituteId,
        'branch_id' => $branchId,
        'fee_sub_head_id' => $subHeadId,
        'payable_date_start' => $start,
        'payable_date_end' => $end,
        'created_at' => $now,
        'updated_at' => $now,
    ]);
    $dateCount++;
}

echo "  date config rows created: {$dateCount}\n";

DB::table('fee_heads')
    ->whereIn('id', array_values($mappedHeads))
    ->update(['updated_at' => $now]);

echo "Done.\n";
echo '  fee_maps: '.DB::table('fee_maps')->count()."\n";
echo '  fee_map_fee_sub_head: '.DB::table('fee_map_fee_sub_head')->count()."\n";
echo '  fees: '.DB::table('fees')->count()."\n";
echo '  fee_date_configs: '.DB::table('fee_date_configs')->count()."\n";
