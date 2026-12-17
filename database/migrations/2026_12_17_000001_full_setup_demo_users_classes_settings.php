<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        // Branch name
        if (Schema::hasTable('branches')) {
            DB::table('branches')->where('institute_id', 1)->where('name', 'Branch 1')
                ->update(['name' => 'Main Branch', 'updated_at' => $now]);
        }

        // Core settings: timezone, currency symbol, current session 2026-2027
        if (Schema::hasTable('settings')) {
            $settings = [
                'timezone' => 'Asia/Karachi',
                'currency_symbol' => 'Rs.',
                'academic_year' => '3',
                'language' => 'en',
                'mail_type' => 'mail',
            ];
            foreach ($settings as $name => $value) {
                DB::table('settings')->where('institute_id', 1)->where('name', $name)
                    ->update(['value' => $value, 'updated_at' => $now]);
            }
        }

        // Classes Play Group to Matric, each with Section A
        $classIds = [];
        if (Schema::hasTable('classes')) {
            $classes = ['Play Group', 'Nursery', 'Prep', 'Class 1', 'Class 2', 'Class 3', 'Class 4',
                'Class 5', 'Class 6', 'Class 7', 'Class 8', 'Class 9', 'Class 10'];
            foreach ($classes as $name) {
                $id = DB::table('classes')->where('institute_id', 1)->where('class_name', $name)->value('id');
                if (!$id) {
                    $id = DB::table('classes')->insertGetId([
                        'institute_id' => 1, 'branch_id' => 1, 'class_name' => $name,
                        'status' => 1, 'created_at' => $now, 'updated_at' => $now,
                    ]);
                }
                $classIds[$name] = $id;
                if (Schema::hasTable('sections')) {
                    $exists = DB::table('sections')->where('institute_id', 1)
                        ->where('class_id', $id)->where('section_name', 'A')->exists();
                    if (!$exists) {
                        DB::table('sections')->insert([
                            'institute_id' => 1, 'branch_id' => 1, 'class_id' => $id,
                            'section_name' => 'A', 'status' => 1,
                            'created_at' => $now, 'updated_at' => $now,
                        ]);
                    }
                }
            }
        }

        // Core subjects for Class 1 to Class 10
        if (Schema::hasTable('subjects')) {
            $subjects = [
                ['English', 'ENG'], ['Urdu', 'URD'], ['Mathematics', 'MATH'],
                ['Islamiyat', 'ISL'], ['General Science', 'SCI'], ['Computer', 'COMP'],
            ];
            foreach ($classIds as $name => $classId) {
                if (!str_starts_with($name, 'Class ')) {
                    continue;
                }
                foreach ($subjects as $i => [$subject, $code]) {
                    $exists = DB::table('subjects')->where('institute_id', 1)
                        ->where('class_id', $classId)->where('subject_name', $subject)->exists();
                    if (!$exists) {
                        DB::table('subjects')->insert([
                            'institute_id' => 1, 'branch_id' => 1, 'subject_name' => $subject,
                            'subject_code' => $code, 'subject_short_form' => $code,
                            'class_id' => $classId, 'sl_no' => $i + 1,
                            'full_mark' => 100, 'pass_mark' => 33,
                            'created_at' => $now, 'updated_at' => $now,
                        ]);
                    }
                }
            }
        }

        // Roles with sensible permission subsets
        $roleIds = [];
        if (Schema::hasTable('roles')) {
            $rolePermissions = [
                'Teacher' => ['dashboard', 'student_attendance_', 'student_information_student_index',
                    'student_information_all_student_list', 'exam_', 'routine_'],
                'Student' => ['dashboard'],
                'Accountant' => ['dashboard', 'fees_management_', 'accounts_', 'accounting_',
                    'payroll_', 'student_information_student_index'],
                'Librarian' => ['dashboard', 'library_', 'student_information_student_index'],
            ];
            foreach ($rolePermissions as $role => $prefixes) {
                $id = DB::table('roles')->where('name', $role)->value('id');
                if (!$id) {
                    $id = DB::table('roles')->insertGetId([
                        'institute_id' => 1, 'branch_id' => 1, 'name' => $role,
                        'guard_name' => 'web', 'description' => 'This is ' . $role . ' role',
                        'created_at' => $now, 'updated_at' => $now,
                    ]);
                }
                $roleIds[$role] = $id;

                if (Schema::hasTable('permissions') && Schema::hasTable('role_has_permissions')) {
                    $permissionIds = DB::table('permissions')
                        ->where(function ($q) use ($prefixes) {
                            foreach ($prefixes as $prefix) {
                                $q->orWhere('name', 'like', $prefix . '%');
                            }
                        })->pluck('id');
                    foreach ($permissionIds as $permissionId) {
                        DB::table('role_has_permissions')->insertOrIgnore([
                            'permission_id' => $permissionId, 'role_id' => $id,
                        ]);
                    }
                }
            }
        }

        // Demo users matching the login page demo buttons
        if (Schema::hasTable('users')) {
            $demoUsers = [
                ['Accountant', 'accountant@gmail.com', 'Accountant'],
                ['Librarian', 'librarian@gmail.com', 'Librarian'],
                ['Teacher', 'teacher1@gmail.com', 'Teacher'],
                ['Student', 'student@gmail.com', 'Student'],
            ];
            foreach ($demoUsers as [$name, $email, $type]) {
                if (!DB::table('users')->where('email', $email)->exists()) {
                    DB::table('users')->insert([
                        'institute_id' => 1, 'branch_id' => 1, 'name' => $name,
                        'email' => $email, 'password' => Hash::make('12345678'),
                        'phone' => '00000000000', 'role_id' => $roleIds[$type] ?? null,
                        'status' => 1, 'user_type' => $type, 'user_status' => '1',
                        'created_at' => $now, 'updated_at' => $now,
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        // Setup data is not reverted.
    }
};
