<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\Auth\AdminLoginController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CoursesController;


// Admin login routes (guest only)
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/admin/login', [AdminLoginController::class, 'login']);
});

// Admin dashboard routes (admin middleware required)
Route::middleware('admin')->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');
    // User routes
    Route::get('/admin/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/admin/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/admin/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/admin/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/admin/users/{user}', [UserController::class, 'update'])->name('users.update');

    // Course routes
    Route::get('/admin/courses', [CoursesController::class, 'index'])->name('courses.index');
    Route::get('/admin/courses/create', [CoursesController::class, 'create'])->name('courses.create');
    Route::post('/admin/courses', [CoursesController::class, 'store'])->name('courses.store');
    Route::get('/admin/courses/{course}/edit', [CoursesController::class, 'edit'])->name('courses.edit');
    Route::put('/admin/courses/{course}', [CoursesController::class, 'update'])->name('courses.update');
    
    // Route::get('/admin/courses', [CourseController::class, 'index'])->name('admin.courses');
    // Route::get('/admin/instructors', [InstructorController::class, 'index'])->name('admin.instructors');
});
