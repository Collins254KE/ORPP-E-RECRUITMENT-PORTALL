<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\user\DashboardController as UserDashboard;
use App\Http\Controllers\user\ProfileController as UserProfile;
use App\Http\Controllers\admin\AdminDashboardController;
use App\Http\Controllers\admin\ApplicationController as AdminApplication;
use App\Http\Controllers\ApplicationsController;
use App\Http\Controllers\admin\JobController as AdminJob;
use App\Http\Controllers\FileController;

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| EMAIL VERIFICATION
|--------------------------------------------------------------------------
*/
Route::get('/email/verify', fn () => view('auth.verify-email'))
    ->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect()->route('dashboard');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

/*
|--------------------------------------------------------------------------
| PUBLIC JOB LISTINGS
|--------------------------------------------------------------------------
*/
Route::get('/jobs', [ApplicationsController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{id}', [ApplicationsController::class, 'show'])->name('jobs.show');

/*
|--------------------------------------------------------------------------
| USER ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboard::class, 'index'])->name('dashboard');
    Route::get('/profile', [UserProfile::class, 'index'])->name('profile');
    Route::put('/profile', [UserProfile::class, 'update'])->name('profile.update');
    Route::post('/profile/upload', [UserProfile::class, 'uploadDocuments'])->name('profile.upload');
    Route::get('/applications', [ApplicationsController::class, 'userApplications'])->name('applications');
    Route::post('/jobs/{id}/apply', [ApplicationsController::class, 'apply'])->name('jobs.apply');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Job Listings
    Route::resource('job-listings', AdminJob::class);

    // Applications
    Route::get('/applications', [AdminApplication::class, 'index'])->name('applications.index');
    Route::get('/applications/{id}', [AdminApplication::class, 'show'])->name('applications.show');
    Route::put('/applications/{id}', [AdminApplication::class, 'update'])->name('applications.update');
    Route::get('/applications/{job_id}/export', [ApplicationsController::class, 'exportApplicants'])->name('applications.export');
});

/*
|--------------------------------------------------------------------------
| FILES (Secured)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('files')->name('files.')->group(function () {
    Route::get('/academic-record/{id}/view', [FileController::class, 'viewAcademicRecord'])->name('academic_record.view');
    Route::get('/academic-record/{id}/download', [FileController::class, 'downloadAcademicRecord'])->name('academic_record.download');
});
