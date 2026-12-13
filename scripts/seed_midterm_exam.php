<?php

/**
 * Mid Term test exam setup for Al Islam Educational Complex.
 * Run: php scripts/seed_midterm_exam.php
 *
 * Creates (idempotently):
 *  - Exam "Mid Term" (code MID-2026) for Institute 1 / Branch 1 / Session 1
 *  - class_exams linking the exam to every class (merit: Total Mark Sequential)
 *  - exam_marks for every student x every subject of their class
 *    (deterministic demo marks, grade computed from the institute grade scale)
 *
 * Safe to re-run: existing exam/marks are updated, not duplicated.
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

echo "Mid Term setup: institute {$instituteId}, branch {$branchId}, session {$sessionId}\n";

// ---------------------------------------------------------------- Exam
$examId = DB::table('exams')
    ->where('institute_id', $instituteId)
    ->where('branch_id', $branchId)
    ->where('session_id', $sessionId)
    ->where('name', 'Mid Term')
    ->value('id');

if (! $examId) {
    $examId = DB::table('exams')->insertGetId([
        'institute_id' => $instituteId,
        'branch_id' => $branchId,
        'session_id' => $sessionId,
        'name' => 'Mid Term',
        'exam_code' => 'MID-2026',
        'note' => 'Mid Term Examination 2026-2027 (test setup)',
        'status' => 1,
        'created_at' => $now,
        'updated_at' => $now,
    ]);
    echo "Exam created: #{$examId}\n";
} else {
    DB::table('exams')->where('id', $examId)->update(['status' => 1, 'exam_code' => 'MID-2026', 'updated_at' => $now]);
    echo "Exam exists: #{$examId}\n";
}

// ---------------------------------------------------------------- Merit type
$meritTypeId = DB::table('merit_process_types')
    ->where('institute_id', $instituteId)
    ->where('branch_id', $branchId)
    ->value('id') ?: DB::table('merit_process_types')->insertGetId([
        'institute_id' => $instituteId, 'branch_id' => $branchId,
        'type' => 'Total Mark(Sequential)', 'serial' => 1,
        'created_at' => $now, 'updated_at' => $now,
    ]);

// ---------------------------------------------------------------- Class exams + subjects
$classes = DB::table('classes')
    ->where('institute_id', $instituteId)
    ->where('branch_id', $branchId)
    ->orderBy('id')->get();

$linked = 0;
foreach ($classes as $class) {
    $exists = DB::table('class_exams')
        ->where('institute_id', $instituteId)->where('branch_id', $branchId)
        ->where('class_id', $class->id)->where('exam_id', $examId)->exists();
    if (! $exists) {
        DB::table('class_exams')->insert([
            'institute_id' => $instituteId, 'branch_id' => $branchId,
            'class_id' => $class->id, 'exam_id' => $examId,
            'merit_process_type_id' => $meritTypeId, 'session_id' => $sessionId,
            'created_at' => $now, 'updated_at' => $now,
        ]);
        $linked++;
    }
}
echo "Classes linked to Mid Term: {$linked} (total ".count($classes).")\n";

// ---------------------------------------------------------------- Grade scale
$grades = DB::table('grades')
    ->where('institute_id', $instituteId)
    ->orderByDesc('number_low')->get();
if ($grades->isEmpty()) {
    throw new RuntimeException('No grade scale found for institute 1 - create grades first.');
}
$gradeFor = function (float $pct) use ($grades) {
    foreach ($grades as $g) {
        if ($pct >= (float) $g->number_low && $pct <= (float) $g->number_high) {
            return [$g->grade_name, (float) $g->grade_point];
        }
    }
    $last = $grades->last();
    return [$last->grade_name, (float) $last->grade_point];
};

// ---------------------------------------------------------------- Marks
// Deterministic pseudo-random: same student+subject always gets same mark on re-run.
$students = DB::table('student_sessions AS ss')
    ->join('students AS s', 's.id', '=', 'ss.student_id')
    ->where('ss.institute_id', $instituteId)
    ->where('ss.branch_id', $branchId)
    ->where('ss.session_id', $sessionId)
    ->select('ss.student_id', 'ss.class_id', 'ss.group_id', 's.first_name', 's.last_name')
    ->orderBy('ss.class_id')->orderBy('ss.roll')
    ->get();

$inserted = 0; $updated = 0; $failedDemo = 0;
foreach ($students as $st) {
    $subjects = DB::table('subjects')
        ->where('institute_id', $instituteId)->where('branch_id', $branchId)
        ->where('class_id', $st->class_id)
        ->orderBy('id')->get();

    foreach ($subjects as $sub) {
        $full = (float) ($sub->full_mark ?: 100);
        // 33..97 range, varied by student/subject; a couple of deliberate fails
        $seed = ($st->student_id * 37 + $sub->id * 11 + $st->class_id * 7) % 100;
        $marks = round(33 + ($seed * 64) / 100, 2); // 33.00 .. 96.36 approx
        if (($st->student_id === 3 && $sub->subject_code === 'MAT') || ($st->student_id === 18 && $sub->subject_code === 'ENG')) {
            $marks = 28.00; // demo fail so PASSED/FAILED badges both show
            $failedDemo++;
        }
        $pct = $full > 0 ? round(($marks / $full) * 100, 2) : 0;
        [$gradeName, $gradePoint] = $gradeFor($pct);
        $status = $marks >= (float) ($sub->pass_mark ?: 33) ? 'pass' : 'fail';

        $row = [
            'institute_id' => $instituteId, 'branch_id' => $branchId,
            'session_id' => $sessionId, 'student_id' => $st->student_id,
            'class_id' => $st->class_id, 'group_id' => $st->group_id,
            'subject_id' => $sub->id, 'exam_id' => $examId,
            'mark1' => $marks, 'mark2' => 0, 'mark3' => 0, 'mark4' => 0, 'mark5' => 0, 'mark6' => 0,
            'total_marks' => $marks, 'percentage' => $pct,
            'grade' => $gradeName, 'grade_point' => $gradePoint,
            'status' => $status, 'remarks' => null,
            'is_absent' => 0, 'is_exempted' => 0, 'source' => 'manual',
            'updated_at' => $now,
        ];

        $existing = DB::table('exam_marks')
            ->where('institute_id', $instituteId)->where('student_id', $st->student_id)
            ->where('subject_id', $sub->id)->where('exam_id', $examId)->where('session_id', $sessionId)
            ->value('id');

        if ($existing) {
            DB::table('exam_marks')->where('id', $existing)->update($row);
            $updated++;
        } else {
            $row['created_at'] = $now;
            DB::table('exam_marks')->insert($row);
            $inserted++;
        }
    }
}
echo "Marks inserted: {$inserted}, updated: {$updated}, demo-fail subjects: {$failedDemo}\n";

// ---------------------------------------------------------------- Enable public result page
DB::table('settings')->where('institute_id', $instituteId)->where('name', 'exam_result_status')
    ->update(['value' => 'yes', 'updated_at' => $now]);
echo "Public result page enabled (exam_result_status = yes)\n";

echo "Done. Test on frontend: /result-page  e.g. Class 1 + Roll 1 (Ayaan Islam), Class 3 + Roll 17\n";
