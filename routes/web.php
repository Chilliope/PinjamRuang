<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardSuperAdminController;
use App\Http\Controllers\SuperAdmin\MajorController;
use App\Http\Controllers\SuperAdmin\StudyProgramController;
use App\Http\Controllers\SuperAdmin\BuildingController;
use App\Http\Controllers\SuperAdmin\SchoolClassController;
use App\Http\Controllers\SuperAdmin\RoomController;
use App\Http\Controllers\SuperAdmin\UserController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\RoomRequestController;
use App\Http\Controllers\Admin\RoomController as AdminRoomController;
use App\Http\Controllers\Admin\RoomScheduleController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\RoomController as StudentRoomController;
use App\Http\Controllers\Student\RoomRequestController as StudentRoomRequestController;

Route::view('/tailwind-test', 'tailwind-test');

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware(['auth', 'student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/', [StudentDashboardController::class, 'index'])->name('dashboard');
    Route::get('/rooms', [StudentRoomController::class, 'index'])->name('rooms.index');
    Route::get('/rooms/{room}/availability', [StudentRoomRequestController::class, 'checkAvailability'])->name('requests.availability');
    Route::get('/rooms/{room}/request', [StudentRoomRequestController::class, 'create'])->name('requests.create');
    Route::post('/rooms/{room}/request', [StudentRoomRequestController::class, 'store'])->name('requests.store');
    Route::patch('/requests/{roomRequest}/cancel', [StudentRoomRequestController::class, 'cancel'])->name('requests.cancel');
    Route::get('/requests', [StudentRoomRequestController::class, 'index'])->name('requests.index');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/requests', [RoomRequestController::class, 'index'])->name('requests.index');
    Route::get('/requests/{roomRequest}', [RoomRequestController::class, 'show'])->name('requests.show');
    Route::patch('/requests/{roomRequest}/status', [RoomRequestController::class, 'updateStatus'])->name('requests.update-status');

    Route::resource('schedules', RoomScheduleController::class)->except(['show']);

    Route::resource('rooms', AdminRoomController::class)->except(['show']);
});

Route::middleware(['auth', 'super_admin'])->prefix('super-admin')->name('super-admin.')->group(function () {
    Route::get('/', [DashboardSuperAdminController::class, 'index'])->name('dashboard');
    Route::resource('majors', MajorController::class)->except(['show']);
    Route::resource('study-programs', StudyProgramController::class)->except(['show']);
    Route::resource('buildings', BuildingController::class)->except(['show']);
    Route::resource('classes', SchoolClassController::class)->parameters(['classes' => 'schoolClass'])->except(['show']);
    Route::resource('rooms', RoomController::class)->except(['show']);
    Route::resource('users', UserController::class)->except(['show']);
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->middleware('throttle:5,1')->name('login.authenticate');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});