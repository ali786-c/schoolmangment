<?php

/**
 * Weekly class routine (timetable) seeder.
 * Run: php scripts/seed_class_routines.php
 *
 * Fills `class_routines` for Institute 1 / Branch 1 so every section has a real
 * timetable and each teacher's "My Class Schedule" page shows their periods.
 *
 * Days are stored UPPERCASE (SATURDAY..THURSDAY) because the teacher schedule
 * blade renders that exact list. Assignment is greedy and conflict-free: a
 * teacher never gets two sections in the same slot, and a section never gets two
 * subjects in the same slot. Idempotent: wipes this tenant's rows first.
 */

use Illuminate\Support\Facades\DB;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$instituteId = 1;
$branchId = 1;

$days = ['SATURDAY', 'SUNDAY', 'MONDAY', 'TUESDAY', 'WEDNESDAY', 'THURSDAY'];

// 6 periods a day, 45 minutes each
$periods = [
    ['08:00:00', '08:45:00'],
    ['08:45:00', '09:30:00'],
    ['09:30:00', '10:15:00'],
    ['10:45:00', '11:30:00'],
    ['11:30:00', '12:15:00'],
    ['12:15:00', '13:00:00'],
];

// Working days for the routine grid.
foreach ($days as $day) {
    $exists = DB::table('class_days')
        ->where('institute_id', $instituteId)
        ->where('branch_id', $branchId)
        ->where('day', $day)
        ->exists();

    if (! $exists) {
        DB::table('class_days')->insert([
            'institute_id' => $instituteId,
            'branch_id' => $branchId,
            'day' => $day,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}

// Fresh rebuild so re-running never duplicates rows.
$deleted = DB::table('class_routines')
    ->where('institute_id', $instituteId)
    ->where('branch_id', $branchId)
    ->delete();
echo "Cleared {$deleted} existing routine rows\n";

$sections = DB::table('sections')
    ->where('institute_id', $instituteId)
    ->where('branch_id', $branchId)
    ->orderBy('class_id')
    ->orderBy('section_name')
    ->get();

// section_id => [class_id, subject rows with assigned teacher]
$plans = [];
foreach ($sections as $section) {
    $subjects = DB::table('subjects')
        ->where('institute_id', $instituteId)
        ->where('branch_id', $branchId)
        ->where('class_id', $section->class_id)
        ->orderBy('id')
        ->get();

    foreach ($subjects as $subject) {
        $teacherId = DB::table('assign_subjects')
            ->where('section_id', $section->id)
            ->where('subject_id', $subject->id)
            ->value('teacher_id');

        if (! $teacherId) {
            echo "Skip: no teacher for section {$section->id} / subject {$subject->subject_name}\n";

            continue;
        }

        $plans[$section->id][] = [
            'class_id' => $section->class_id,
            'section_id' => $section->id,
            'subject_id' => $subject->id,
            'teacher_id' => (int) $teacherId,
            'section_name' => $section->section_name,
        ];
    }
}

$teacherBusy = [];   // "DAY|periodIndex|teacherId" => true
$sectionBusy = [];   // "DAY|periodIndex|sectionId" => true
$rows = [];

// Every subject gets 2 periods a week, on different days. Candidate day/period
// order is rotated per section and per subject so the timetable spreads across
// the whole week instead of piling every class onto Saturday and Sunday.
$sectionIndex = 0;
foreach ($plans as $sectionId => $subjects) {
    foreach ($subjects as $subIndex => $subject) {
        $placed = 0;
        $usedDays = [];

        for ($attempt = 0; $attempt < 30 && $placed < 2; $attempt++) {
            $day = $days[($subIndex + $sectionIndex + $attempt) % count($days)];

            if (isset($usedDays[$day])) {
                continue;
            }

            foreach ($periods as $pIndex => [$start, $end]) {
                // rotate which period this section prefers
                $rotated = ($pIndex + $sectionIndex + $subIndex) % count($periods);
                [$start, $end] = $periods[$rotated];
                $pIndex = $rotated;

                $teacherKey = $day.'|'.$pIndex.'|'.$subject['teacher_id'];
                $sectionKey = $day.'|'.$pIndex.'|'.$sectionId;

                if (isset($teacherBusy[$teacherKey]) || isset($sectionBusy[$sectionKey])) {
                    continue;
                }

                $usedDays[$day] = true;

                $teacherBusy[$teacherKey] = true;
                $sectionBusy[$sectionKey] = true;

                $rows[] = [
                    'institute_id' => $instituteId,
                    'branch_id' => $branchId,
                    'class_id' => $subject['class_id'],
                    'section_id' => $sectionId,
                    'subject_id' => $subject['subject_id'],
                    'day' => $day,
                    'start_time' => $start,
                    'end_time' => $end,
                    'teacher_id' => $subject['teacher_id'],
                    'room' => 'Room-'.$subject['class_id'].$subject['section_name'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                $placed++;

                break;
            }
        }

        if ($placed < 2) {
            echo "WARN: placed only {$placed}/2 for section {$sectionId} subject {$subject['subject_id']}\n";
        }
    }

    $sectionIndex++;
}

foreach (array_chunk($rows, 200) as $chunk) {
    DB::table('class_routines')->insert($chunk);
}

echo 'Inserted '.count($rows)." routine rows\n";

foreach (DB::table('class_routines')
    ->where('institute_id', $instituteId)
    ->select('teacher_id', DB::raw('count(*) as total'))
    ->groupBy('teacher_id')
    ->get() as $row) {
    $name = DB::table('teachers')->where('id', $row->teacher_id)->value('name');
    echo "  teacher {$row->teacher_id} ({$name}): {$row->total} periods/week\n";
}
