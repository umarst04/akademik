<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InstitutionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ClassRoomController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\GradeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Super Admin & Admin Yayasan Routes
    Route::middleware('can:manage-institutions')->group(function () {
        Route::resource('institutions', InstitutionController::class);
        Route::resource('roles', RoleController::class);
    });

    // Manager Users by Institution
    Route::middleware('can:manage-users')->group(function () {
        Route::resource('users', UserController::class);
    });

    // Manage Students
    Route::middleware('can:manage-students')->group(function () {
        Route::resource('students', StudentController::class);
    });

    // Manage Classes
    Route::middleware('can:manage-classes')->group(function () {
        Route::resource('classrooms', ClassRoomController::class);
    });

    // Manage Lessons
    Route::middleware('can:manage-lessons')->group(function () {
        Route::resource('lessons', LessonController::class);
    });

    // Attendance
    Route::middleware('can:manage-attendance')->group(function () {
        Route::resource('attendance', AttendanceController::class);
        Route::get('/attendance/class/{classId}', [AttendanceController::class, 'byClass'])->name('attendance.byClass');
        Route::get('/attendance/student/{studentId}', [AttendanceController::class, 'byStudent'])->name('attendance.byStudent');
    });

    // Grades
    Route::middleware('can:manage-grades')->group(function () {
        Route::resource('grades', GradeController::class);
        Route::get('/student-grades', [GradeController::class, 'studentIndex'])->name('student-grades.index');
        Route::get('/student-grades/{studentId}', [GradeController::class, 'studentShow'])->name('student-grades.show');
    });
});
