<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProfileController;
use App\Models\Course;
use App\Models\User;
use App\Http\Controllers\CoursesController;

Route::get('/', function () {
    $topCourses = Course::with('instructor')
        ->where('status', '1') // Only active courses
        ->orderBy('rating', 'desc')
        ->take(4) // Get top 4 courses
        ->get();
    
    $instructors = User::where('role', User::ROLE_INSTRUCTOR)
        ->withCount('courses')
        ->take(4)
        ->get();
    
    return view('welcome', compact('topCourses','instructors'));
})->name('welcome');

Route::get('/courses', [CoursesController::class, 'index'])->name('courses');

Route::middleware('guest')->group(function () {
    Route::view('/register', 'auth.register')->name('register');
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::post('/login', [LoginController::class, 'login']);
});
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/image', [ProfileController::class, 'deleteImage'])->name('profile.image.delete');
    Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');
}); 