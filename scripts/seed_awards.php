<?php

/**
 * Seeds demo awards (Student/Teacher of the Month & Year) from real
 * students/teachers already in the database, so the homepage awards
 * wall shows something immediately. Safe to re-run: it skips any
 * category that already has an active award.
 *
 * Run:  php scripts/seed_awards.php
 */

use Illuminate\Support\Facades\DB;
use Modules\Frontend\Models\Award;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$instituteId = (int) (DB::table('institutes')->where('status', 1)->orderBy('id')->value('id') ?: 1);
$branchId = (int) (DB::table('branches')->where('institute_id', $instituteId)->where('status', 1)->orderBy('id')->value('id') ?: 1);

$className = fn ($id) => $id ? (DB::table('classes')->where('id', $id)->value('class_name') ?? 'Class '.$id) : 'Student';

$student = function (int $offset) use ($className) {
    $s = DB::table('students')
        ->join('users', 'users.id', '=', 'students.user_id')
        ->leftJoin('student_sessions', 'student_sessions.student_id', '=', 'students.id')
        ->select('students.id', 'users.name', 'student_sessions.class_id')
        ->orderBy('students.id')
        ->skip($offset)->first();

    return $s ? ['name' => $s->name, 'subtitle' => $className($s->class_id)] : null;
};

$teacher = function (int $offset) {
    $t = DB::table('teachers')
        ->join('users', 'users.id', '=', 'teachers.user_id')
        ->select('teachers.id', 'users.name')
        ->orderBy('teachers.id')
        ->skip($offset)->first();

    return $t ? ['name' => $t->name, 'subtitle' => 'Teacher'] : null;
};

$now = now();
$som = $student(0);
$month = now()->format('F Y');

$plan = [
    [
        'category' => Award::CATEGORY_STUDENT_MONTH,
        'person' => $som,
        'period_label' => $month,
        'description' => 'Consistent academic excellence, good behaviour and helping classmates.',
    ],
    [
        'category' => Award::CATEGORY_STUDENT_YEAR,
        'person' => $student(1),
        'period_label' => 'Session 2026–27',
        'description' => 'Outstanding overall performance through the academic year.',
    ],
    [
        'category' => Award::CATEGORY_TEACHER_MONTH,
        'person' => $teacher(0),
        'period_label' => $month,
        'description' => 'Dedicated teaching, careful mentoring and an inspiring classroom.',
    ],
    [
        'category' => Award::CATEGORY_TEACHER_YEAR,
        'person' => $teacher(1),
        'period_label' => 'Session 2026–27',
        'description' => 'Exceptional commitment to students and to the school throughout the year.',
    ],
];

foreach ($plan as $row) {
    if (! $row['person']) {
        echo "skip {$row['category']}: no person available\n";
        continue;
    }

    $exists = Award::where('institute_id', $instituteId)
        ->where('category', $row['category'])
        ->where('status', 1)
        ->exists();

    if ($exists) {
        echo "skip {$row['category']}: active award already exists\n";
        continue;
    }

    Award::create([
        'institute_id' => $instituteId,
        'branch_id' => $branchId,
        'category' => $row['category'],
        'name' => $row['person']['name'],
        'subtitle' => $row['person']['subtitle'],
        'photo' => null,
        'description' => $row['description'],
        'period_label' => $row['period_label'],
        'sort_order' => 0,
        'status' => 1,
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    echo "created {$row['category']}: {$row['person']['name']}\n";
}

echo 'Total active awards: '.Award::where('institute_id', $instituteId)->where('status', 1)->count()."\n";
