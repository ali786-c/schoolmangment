<?php

/**
 * Assigns every subject of every class to a teacher, per section.
 * Run: php scripts/seed_assign_subjects.php
 *
 * Subject -> teacher mapping is fixed (one teacher per subject, all classes).
 * Idempotent: rows already present are updated, duplicates are not created.
 */

use Illuminate\Support\Facades\DB;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$instituteId = 1;
$branchId = 1;
$now = now();

// subject name => teacher id
$teacherBySubject = [
    'Bangla' => 1,          // Rahim Uddin
    'English' => 2,         // Karim Ahmed
    'Mathematics' => 3,     // Fatema Begum
    'Science' => 4,         // Nasrin Akter
    'ICT' => 5,             // Jamal Hossain
];

$subjects = DB::table('subjects')
    ->where('institute_id', $instituteId)
    ->where('branch_id', $branchId)
    ->whereNull('deleted_at')
    ->orderBy('class_id')
    ->get();

$sections = DB::table('sections')
    ->where('institute_id', $instituteId)
    ->where('branch_id', $branchId)
    ->whereNull('deleted_at')
    ->orderBy('class_id')
    ->get();

$created = 0;
$updated = 0;

foreach ($subjects as $subject) {
    $teacherId = $teacherBySubject[$subject->subject_name] ?? null;

    if (! $teacherId) {
        echo "  ! no teacher mapped for subject: {$subject->subject_name}\n";

        continue;
    }

    foreach ($sections->where('class_id', $subject->class_id) as $section) {
        $existing = DB::table('assign_subjects')
            ->where('institute_id', $instituteId)
            ->where('branch_id', $branchId)
            ->where('subject_id', $subject->id)
            ->where('section_id', $section->id)
            ->first();

        if ($existing) {
            if ((int) $existing->teacher_id !== $teacherId) {
                DB::table('assign_subjects')->where('id', $existing->id)->update([
                    'teacher_id' => $teacherId,
                    'updated_at' => $now,
                ]);
                $updated++;
            }

            continue;
        }

        DB::table('assign_subjects')->insert([
            'institute_id' => $instituteId,
            'branch_id' => $branchId,
            'subject_id' => $subject->id,
            'section_id' => $section->id,
            'teacher_id' => $teacherId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $created++;
    }
}

echo "assign_subjects rows created: {$created}\n";
echo "assign_subjects rows updated: {$updated}\n";
echo 'total rows: '.DB::table('assign_subjects')->count()."\n";

$summary = DB::table('assign_subjects')
    ->join('subjects', 'subjects.id', '=', 'assign_subjects.subject_id')
    ->join('teachers', 'teachers.id', '=', 'assign_subjects.teacher_id')
    ->select('subjects.subject_name', 'teachers.name', DB::raw('COUNT(*) as total'))
    ->groupBy('subjects.subject_name', 'teachers.name')
    ->orderBy('subjects.subject_name')
    ->get();

foreach ($summary as $row) {
    echo "  {$row->subject_name} -> {$row->name} ({$row->total} assignments)\n";
}
