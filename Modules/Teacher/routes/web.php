<?php

use Illuminate\Support\Facades\Route;
use Modules\Academic\Http\Controllers\WEB\AttendanceController;
use Modules\Teacher\Http\Controllers\WEB\BehaviorController;
use Modules\Teacher\Http\Controllers\WEB\ClassLessonController;
use Modules\Teacher\Http\Controllers\WEB\GamificationController;
use Modules\Teacher\Http\Controllers\WEB\PrayerController;
use Modules\Teacher\Http\Controllers\WEB\QrAttendanceController;
use Modules\Teacher\Http\Controllers\WEB\ResourceController;
use Modules\Teacher\Http\Controllers\WEB\TeacherController;

/** Teacher Route Group **/
Route::group(['middleware' => ['auth', 'teacher']], function () {
    // Student attendance for the teacher panel. The back-office /student-attendance
    // route is blocked for portal users by RejectPortalWebUser, so teachers get
    // their own copies of the same controller actions (scoped to their classes).
    Route::match(['get', 'post'], 'teacher/student-attendance', [AttendanceController::class, 'student_attendance'])
        ->name('teacher.student_attendance');
    Route::post('teacher/student-attendance-save', [AttendanceController::class, 'student_attendance_save'])
        ->name('teacher.student_attendance.save');

    Route::get('teacher/qr-attendance', [QrAttendanceController::class, 'index']);
    Route::post('teacher/qr-attendance/scan', [QrAttendanceController::class, 'scan']);
    Route::get('teacher/my-profile', [TeacherController::class, 'my_profile']);
    Route::get('teacher/class-schedule', [TeacherController::class, 'class_schedule']);
    Route::get('teacher/assignments', [TeacherController::class, 'assignments']);
    Route::get('teacher/create-assignment', [TeacherController::class, 'create_assignment']);
    Route::post('teacher/store-assignment', [TeacherController::class, 'store_assignment']);
    Route::get('teacher/edit-assignment/{id}', [TeacherController::class, 'edit_assignment']);
    Route::get('teacher/assignment/{id}', [TeacherController::class, 'show_assignment']);
    Route::post('teacher/update-assignment/{id}', [TeacherController::class, 'update_assignment']);
    Route::get('teacher/destroy-assignment/{id}', [TeacherController::class, 'destroy_assignment']);
    Route::resource('resources', ResourceController::class);
    Route::resource('classlessons', ClassLessonController::class);
    Route::resource('prayers', PrayerController::class);
    Route::post('behaviors/students', [BehaviorController::class, 'getStudents'])->name('behaviors.students');
    Route::resource('behaviors', BehaviorController::class);
    Route::resource('gamifications', GamificationController::class);
});
