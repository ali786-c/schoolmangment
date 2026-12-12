<?php

/**
 * Demo data seeder for the School ERP.
 * Run: php scripts/seed_demo.php
 *
 * Seeds Institute 1 / Branch 1 (the superadmin tenant) with classes, sections,
 * subjects, teachers, staff and students so every module has something to show.
 * Idempotent-ish: it skips rows that already exist by natural key.
 */

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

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
$password = Hash::make('12345678');

echo "Seeding institute {$instituteId}, branch {$branchId}, session {$sessionId}\n";

// ---------------------------------------------------------------- Classes
$classNames = ['Class 1', 'Class 2', 'Class 3', 'Class 4', 'Class 5'];
$classIds = [];
foreach ($classNames as $name) {
    $id = DB::table('classes')
        ->where('institute_id', $instituteId)
        ->where('branch_id', $branchId)
        ->where('class_name', $name)
        ->value('id');

    if (! $id) {
        $id = DB::table('classes')->insertGetId([
            'institute_id' => $instituteId,
            'branch_id' => $branchId,
            'class_name' => $name,
            'status' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
    $classIds[$name] = $id;
}
echo 'Classes: '.count($classIds)."\n";

// ---------------------------------------------------------------- Groups
$groupNames = ['Science', 'Commerce', 'Arts'];
$groupIds = [];
foreach ($groupNames as $name) {
    $id = DB::table('student_groups')
        ->where('institute_id', $instituteId)
        ->where('branch_id', $branchId)
        ->where('group_name', $name)
        ->value('id');
    if (! $id) {
        $id = DB::table('student_groups')->insertGetId([
            'institute_id' => $instituteId,
            'branch_id' => $branchId,
            'group_name' => $name,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
    $groupIds[$name] = $id;
}

// ---------------------------------------------------------------- Sections
$sectionNames = ['A', 'B'];
$sectionIds = []; // [classId][sectionName] => id
foreach ($classIds as $className => $classId) {
    foreach ($sectionNames as $sectionName) {
        $id = DB::table('sections')
            ->where('institute_id', $instituteId)
            ->where('branch_id', $branchId)
            ->where('class_id', $classId)
            ->where('section_name', $sectionName)
            ->value('id');
        if (! $id) {
            $id = DB::table('sections')->insertGetId([
                'institute_id' => $instituteId,
                'branch_id' => $branchId,
                'class_id' => $classId,
                'section_name' => $sectionName,
                'capacity' => 40,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
        $sectionIds[$classId][$sectionName] = $id;
    }
}
echo 'Sections: '.(count($classIds) * count($sectionNames))."\n";

// ---------------------------------------------------------------- Subjects
$subjectDefs = [
    ['Bangla', 'BAN', 100, 33],
    ['English', 'ENG', 100, 33],
    ['Mathematics', 'MAT', 100, 33],
    ['Science', 'SCI', 100, 33],
    ['ICT', 'ICT', 100, 33],
];
$subjectCount = 0;
foreach ($classIds as $className => $classId) {
    foreach ($subjectDefs as [$sName, $sCode, $full, $pass]) {
        $exists = DB::table('subjects')
            ->where('institute_id', $instituteId)
            ->where('branch_id', $branchId)
            ->where('class_id', $classId)
            ->where('subject_code', $sCode)
            ->exists();
        if (! $exists) {
            DB::table('subjects')->insert([
                'institute_id' => $instituteId,
                'branch_id' => $branchId,
                'subject_name' => $sName,
                'subject_code' => $sCode,
                'subject_short_form' => $sCode,
                'subject_type' => 'Theory',
                'class_id' => $classId,
                'full_mark' => $full,
                'pass_mark' => $pass,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $subjectCount++;
        }
    }
}
echo "Subjects: {$subjectCount}\n";

// ---------------------------------------------------------------- Teachers
$teacherDefs = [
    ['Rahim Uddin', 'Senior Teacher', 'Male', '01711000001', 'rahim.teacher@school.test'],
    ['Karim Ahmed', 'Assistant Teacher', 'Male', '01711000002', 'karim.teacher@school.test'],
    ['Fatema Begum', 'Assistant Teacher', 'Female', '01711000003', 'fatema.teacher@school.test'],
    ['Nasrin Akter', 'Lecturer', 'Female', '01711000004', 'nasrin.teacher@school.test'],
    ['Jamal Hossain', 'Head of Department', 'Male', '01711000005', 'jamal.teacher@school.test'],
];
$teacherCount = 0;
foreach ($teacherDefs as [$tName, $designation, $gender, $phone, $email]) {
    $exists = DB::table('teachers')
        ->where('institute_id', $instituteId)
        ->where('branch_id', $branchId)
        ->where('phone', $phone)
        ->exists();
    if ($exists) {
        continue;
    }

    $userId = DB::table('users')->insertGetId([
        'institute_id' => $instituteId,
        'branch_id' => $branchId,
        'name' => $tName,
        'username' => strtolower(str_replace(' ', '.', $tName)),
        'email' => $email,
        'password' => $password,
        'phone' => $phone,
        'status' => 1,
        'user_type' => 'Teacher',
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    DB::table('teachers')->insert([
        'institute_id' => $instituteId,
        'branch_id' => $branchId,
        'user_id' => $userId,
        'name' => $tName,
        'designation' => $designation,
        'gender' => $gender,
        'phone' => $phone,
        'joining_date' => '2023-01-15',
        'status' => '1',
        'created_at' => $now,
        'updated_at' => $now,
    ]);
    $teacherCount++;
}
echo "Teachers: {$teacherCount}\n";

// ---------------------------------------------------------------- Staff
$staffDefs = [
    ['Abdul Malek', 'Accountant', 'Male', '01722000001', 'abdul.staff@school.test'],
    ['Shirin Sultana', 'Librarian', 'Female', '01722000002', 'shirin.staff@school.test'],
    ['Mizanur Rahman', 'Office Assistant', 'Male', '01722000003', 'mizan.staff@school.test'],
];
$staffCount = 0;
foreach ($staffDefs as [$sName, $designation, $gender, $phone, $email]) {
    $exists = DB::table('staffs')
        ->where('institute_id', $instituteId)
        ->where('branch_id', $branchId)
        ->where('phone', $phone)
        ->exists();
    if ($exists) {
        continue;
    }

    $userId = DB::table('users')->insertGetId([
        'institute_id' => $instituteId,
        'branch_id' => $branchId,
        'name' => $sName,
        'username' => strtolower(str_replace(' ', '.', $sName)),
        'email' => $email,
        'password' => $password,
        'phone' => $phone,
        'status' => 1,
        'user_type' => 'Staff',
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    DB::table('staffs')->insert([
        'institute_id' => $instituteId,
        'branch_id' => $branchId,
        'user_id' => $userId,
        'name' => $sName,
        'designation' => $designation,
        'gender' => $gender,
        'phone' => $phone,
        'joining_date' => '2023-02-01',
        'status' => '1',
        'created_at' => $now,
        'updated_at' => $now,
    ]);
    $staffCount++;
}
echo "Staff: {$staffCount}\n";

// ---------------------------------------------------------------- Students
$firstNames = ['Ayaan', 'Sara', 'Rifat', 'Nusrat', 'Tanvir', 'Mim', 'Sabbir', 'Jannat', 'Arif', 'Tania',
    'Hasan', 'Rupa', 'Imran', 'Sumaiya', 'Fahim', 'Lamia', 'Rakib', 'Nabila', 'Shakib', 'Munia'];
$lastNames = ['Islam', 'Akter', 'Hossain', 'Khan', 'Ahmed', 'Chowdhury', 'Rahman', 'Sultana'];
$genders = ['Male', 'Female'];
$religions = ['Islam', 'Hindu'];
$bloodGroups = ['A+', 'B+', 'O+', 'AB+', 'A-', 'O-'];

$studentCount = 0;
$roll = 1;
$classList = array_values($classIds);
foreach ($classList as $ci => $classId) {
    foreach ($sectionNames as $sectionName) {
        $sectionId = $sectionIds[$classId][$sectionName];
        for ($i = 0; $i < 4; $i++) {
            $first = $firstNames[($studentCount) % count($firstNames)];
            $last = $lastNames[($studentCount) % count($lastNames)];
            $gender = $genders[$studentCount % 2];
            $phone = '018'.str_pad((string) (10000000 + $studentCount), 8, '0', STR_PAD_LEFT);
            $email = 'student'.($studentCount + 1).'@school.test';

            $exists = DB::table('students')
                ->where('institute_id', $instituteId)
                ->where('branch_id', $branchId)
                ->where('phone', $phone)
                ->exists();
            if ($exists) {
                $studentCount++;
                continue;
            }

            $userId = DB::table('users')->insertGetId([
                'institute_id' => $instituteId,
                'branch_id' => $branchId,
                'name' => $first.' '.$last,
                'username' => 'student'.($studentCount + 1),
                'email' => $email,
                'password' => $password,
                'phone' => $phone,
                'status' => 1,
                'user_type' => 'Student',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $studentId = DB::table('students')->insertGetId([
                'institute_id' => $instituteId,
                'branch_id' => $branchId,
                'user_id' => $userId,
                'first_name' => $first,
                'last_name' => $last,
                'phone' => $phone,
                'registration_no' => 'REG'.str_pad((string) ($studentCount + 1), 5, '0', STR_PAD_LEFT),
                'father_name' => 'Mr. '.$last,
                'mother_name' => 'Mrs. '.$last,
                'birthday' => '2015-0'.(($studentCount % 9) + 1).'-15',
                'gender' => $gender,
                'blood_group' => $bloodGroups[$studentCount % count($bloodGroups)],
                'religion' => $religions[$studentCount % 2],
                'address' => 'House '.($studentCount + 1).', Road 5, Dhaka',
                'status' => '1',
                'access_key' => '12345678',
                'date_of_admission' => '2024-01-10',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('student_sessions')->insert([
                'institute_id' => $instituteId,
                'branch_id' => $branchId,
                'session_id' => $sessionId,
                'student_id' => $studentId,
                'class_id' => $classId,
                'section_id' => $sectionId,
                'group_id' => null,
                'roll' => (string) $roll,
                'qr_code' => 'QR'.str_pad((string) ($studentCount + 1), 8, '0', STR_PAD_LEFT),
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $studentCount++;
            $roll++;
        }
    }
}
echo "Students: {$studentCount}\n";

echo "Done.\n";
