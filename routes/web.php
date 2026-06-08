<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\User\ProjectController;
use App\Http\Controllers\User\CertificationController;
use App\Http\Controllers\User\BlogController;
use App\Http\Controllers\User\PostController;
use App\Http\Controllers\User\CourseController;
use App\Http\Controllers\User\LectureController;
use App\Http\Controllers\User\MediaController;
use App\Http\Controllers\User\ContactMessageController;
use App\Http\Controllers\User\ProfileController as UserProfileController;
use App\Http\Controllers\UserSiteController;
use Illuminate\Support\Facades\Route;

// Public Landing Page
Route::get('/', function () {
    return view('custom.guest.index');
})->name('landing');

// Public Contact Form POST Route
Route::post('/user/messages', [ContactMessageController::class, 'store'])->name('user.messages.store');

// Authenticated Dashboard Routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('user')->name('user.')->group(function () {
        Route::resource('projects', ProjectController::class);
        Route::resource('certifications', CertificationController::class);
        Route::resource('blogs', BlogController::class);
        Route::resource('posts', PostController::class);
        Route::resource('courses', CourseController::class);
        Route::resource('lectures', LectureController::class);
        Route::resource('media', MediaController::class);
        Route::resource('messages', ContactMessageController::class)->except(['store']);
        Route::resource('profile', UserProfileController::class)->only(['index', 'store', 'update']);
    });
});

// Breeze Auth Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/auth-profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/auth-profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/auth-profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Dynamic Portfolio Routes (Should be placed at the bottom to avoid overriding fixed routes)
Route::prefix('{username}')->name('portfolio.')->group(function () {
    Route::get('/', [UserSiteController::class, 'index'])->name('index');
    Route::get('/projects', [UserSiteController::class, 'projectsIndex'])->name('projects');
    Route::get('/projects/{project}', [UserSiteController::class, 'projectShow'])->name('project.show');
    Route::get('/certifications', [UserSiteController::class, 'certificationsIndex'])->name('certifications');
    Route::get('/certifications/{certification}', [UserSiteController::class, 'certificationShow'])->name('certification.show');
    Route::get('/blogs', [UserSiteController::class, 'blogsIndex'])->name('blogs');
    Route::get('/blogs/{blog}', [UserSiteController::class, 'blogShow'])->name('blog.show');
    Route::get('/posts/{post}', [UserSiteController::class, 'postShow'])->name('post.show');
    Route::get('/courses', [UserSiteController::class, 'coursesIndex'])->name('courses');
    Route::get('/courses/{course}', [UserSiteController::class, 'courseShow'])->name('course.show');
    Route::get('/lectures', [UserSiteController::class, 'lecturesIndex'])->name('lectures');
    Route::get('/lectures/{lecture}', [UserSiteController::class, 'lectureShow'])->name('lecture.show');
});