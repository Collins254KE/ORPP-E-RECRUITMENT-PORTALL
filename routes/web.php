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
use App\Http\Controllers\admin\JobController as AdminJob;
use App\Http\Controllers\FileController;

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('', function () {
        return redirect()->route('login');
    });
    Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
    Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register']);
     Route::get('/auth/register', [App\Http\Controllers\AuthController::class, 'userRegistration']);

    Route::post('/auth/signin', [App\Http\Controllers\AuthController::class, 'signin'])->name('login');
    Route::get('/auth/login', [App\Http\Controllers\AuthController::class, 'userLogin'])->name('login');

    Route::post('/auth/signup', [App\Http\Controllers\AuthController::class, 'signup']);


    

Route::get('password/reset', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])
    ->name('password.request');

Route::post('password/email', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])
    ->name('password.email');

Route::get('reset-password/{token}', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])
    ->name('password.reset');

Route::post('password/update', [App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])
    ->name('password.update');



});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');


    Route::get('/back-to-register', function () {
    auth()->logout();   // log out the current user
    return redirect()->route('register');
})->name('back.to.register');


});

// /*
// |--------------------------------------------------------------------------
// | EMAIL VERIFICATION
// |--------------------------------------------------------------------------
// */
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

// /*
// |--------------------------------------------------------------------------
// | PUBLIC JOB LISTINGS
// |--------------------------------------------------------------------------
// */
// Route::get('/jobs', [ApplicationsController::class, 'index'])->name('jobs.index');
// Route::get('/jobs/{id}', [ApplicationsController::class, 'show'])->name('jobs.show');
   


   
// /*
// |--------------------------------------------------------------------------
// | USER ROUTES
// |--------------------------------------------------------------------------
// */
Route::middleware(['auth','verified'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\user\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [App\Http\Controllers\user\ProfileController::class, 'index'])->name('profile');
    Route::get('/profile/edit', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::get('/my-applications', [App\Http\Controllers\user\ProfileController::class, 'myApplications'])->name('my-applications');
    Route::post('/profile/update/personal', [App\Http\Controllers\user\ProfileController::class, 'updatePersonalDetails'])->name('profile.update.personal');
    Route::post('/profile/update/education', [App\Http\Controllers\user\ProfileController::class, 'updateEducation'])->name('profile.update.education');
    Route::post('/profile/update/qualifications', [App\Http\Controllers\user\ProfileController::class, 'updateQualifications'])->name('profile.update.qualifications');
    Route::post('/profile/update/memberships', [App\Http\Controllers\user\ProfileController::class, 'updateMemberships'])->name('profile.update.memberships');
    Route::post('/profile/update/employment', [App\Http\Controllers\user\ProfileController::class, 'updateEmploymentHistory'])->name('profile.update.employment');
    Route::post('/profile/upload', [App\Http\Controllers\user\ProfileController::class, 'uploadDocuments'])->name('profile.upload');
    Route::post('/profile/update/references', [App\Http\Controllers\user\ProfileController::class, 'updateReferences'])->name('profile.update.references');
    Route::get('/applications', [App\Http\Controllers\ApplicationsController::class, 'userApplications'])->name('user.applications');
    Route::get('/applications/apply/{id}', [App\Http\Controllers\ApplicationsController::class, 'apply'])->name('applications.apply');
    Route::get('/applications/show/{id}', [App\Http\Controllers\ApplicationsController::class, 'show'])->name('applications.show');

    Route::get('/academic-records/create', [App\Http\Controllers\AcademicRecordController::class, 'create'])->name('academic_records.create');
    Route::post('/academic-records', [App\Http\Controllers\AcademicRecordController::class, 'store'])->name('academic_records.store');
    Route::get('/academic-records', [App\Http\Controllers\AcademicRecordController::class, 'index'])->name('academic_records.index');
    Route::get('/academic-records/{id}/edit', [App\Http\Controllers\AcademicRecordController::class, 'edit'])->name('academic_records.edit');
    Route::put('/academic-records/{id}', [App\Http\Controllers\AcademicRecordController::class, 'update'])->name('academic_records.update');
    Route::delete('/academic-records/{id}', [App\Http\Controllers\AcademicRecordController::class, 'destroy'])->name('academic_records.destroy');

    Route::get('/professional-qualifications/create', [App\Http\Controllers\ProfessionalQualificationController::class, 'create'])->name('professional_qualifications.create');
    Route::post('/professional-qualifications', [App\Http\Controllers\ProfessionalQualificationController::class, 'store'])->name('professional_qualifications.store');
    Route::get('/professional-qualifications', [App\Http\Controllers\ProfessionalQualificationController::class, 'index'])->name('professional_qualifications.index');
    Route::get('/professional-qualifications/{id}/edit', [App\Http\Controllers\ProfessionalQualificationController::class, 'edit'])->name('professional_qualifications.edit');
    Route::put('/professional-qualifications/{id}', [App\Http\Controllers\ProfessionalQualificationController::class, 'update'])->name('professional_qualifications.update');
    Route::delete('/professional-qualifications/{id}', [App\Http\Controllers\ProfessionalQualificationController::class, 'destroy'])->name('professional_qualifications.destroy');


    Route::get('/professional-memberships/create', [App\Http\Controllers\ProfessionalMembershipController::class, 'create'])->name('professional_memberships.create');
    Route::post('/professional-memberships', [App\Http\Controllers\ProfessionalMembershipController::class, 'store'])->name('professional_memberships.store');
    Route::get('/professional-memberships', [App\Http\Controllers\ProfessionalMembershipController::class, 'index'])->name('professional_memberships.index');
    Route::get('/professional-memberships/{id}/edit', [App\Http\Controllers\ProfessionalMembershipController::class, 'edit'])->name('professional_memberships.edit');
    Route::put('/professional-memberships/{id}', [App\Http\Controllers\ProfessionalMembershipController::class, 'update'])->name('professional_memberships.update');
    Route::delete('/professional-memberships/{id}', [App\Http\Controllers\ProfessionalMembershipController::class, 'destroy'])->name('professional_memberships.destroy');


    Route::get('/employment-history/create', [App\Http\Controllers\EmploymentHistoryController::class, 'create'])->name('employment_history.create');
    Route::post('/employment-history', [App\Http\Controllers\EmploymentHistoryController::class, 'store'])->name('employment_history.store');
    Route::get('/employment-history', [App\Http\Controllers\EmploymentHistoryController::class, 'index'])->name('employment_history.index');
    Route::get('/employment-history/{id}/edit', [App\Http\Controllers\EmploymentHistoryController::class, 'edit'])->name('employment_history.edit');
    Route::put('/employment-history/{id}', [App\Http\Controllers\EmploymentHistoryController::class, 'update'])->name('employment_history.update');
    Route::delete('/employment-history/{id}', [App\Http\Controllers\EmploymentHistoryController::class, 'destroy'])->name('employment_history.destroy');


    Route::get('/referees/create', [App\Http\Controllers\RefereeController::class, 'create'])->name('referees.create');
    Route::post('/referees', [App\Http\Controllers\RefereeController::class, 'store'])->name('referees.store');
    Route::get('/referees', [App\Http\Controllers\RefereeController::class, 'index'])->name('referees.index');
    Route::get('/referees/{id}/edit', [App\Http\Controllers\RefereeController::class, 'edit'])->name('referees.edit');
    Route::put('/referees/{id}', [App\Http\Controllers\RefereeController::class, 'update'])->name('referees.update');
 Route::delete('/referees/{id}', [App\Http\Controllers\RefereeController::class, 'destroy'])->name('referees.destroy');
//cover letter
    Route::get('/profile/cover-letter', [App\Http\Controllers\CoverLetterController::class, 'index'])->name('cover_letter.index');
    Route::get('/profile/cover-letter/create', [App\Http\Controllers\CoverLetterController::class, 'create'])->name('cover_letter.create');
    Route::post('/profile/cover-letter', [App\Http\Controllers\CoverLetterController::class, 'store'])->name('cover_letter.store');
    Route::get('/profile/cover-letter/edit', [App\Http\Controllers\CoverLetterController::class, 'edit'])->name('cover_letter.edit');
    Route::put('/profile/cover-letter', [App\Http\Controllers\CoverLetterController::class, 'update'])->name('cover_letter.update');


    // File access routes for secure document viewing and downloading
    Route::get('/files/academic-record/{id}/view', [FileController::class, 'viewAcademicRecord'])->name('files.academic_record.view');
    Route::get('/files/academic-record/{id}/download', [FileController::class, 'downloadAcademicRecord'])->name('files.academic_record.download');
    Route::get('/files/professional-qualification/{id}/view', [FileController::class, 'viewProfessionalQualification'])->name('files.professional_qualification.view');
    Route::get('/files/professional-qualification/{id}/download', [FileController::class, 'downloadProfessionalQualification'])->name('files.professional_qualification.download');
    Route::get('/files/professional-membership/{id}/view', [FileController::class, 'viewProfessionalMembership'])->name('files.professional_membership.view');
    Route::get('/files/professional-membership/{id}/download', [FileController::class, 'downloadProfessionalMembership'])->name('files.professional_membership.download');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin/job-listings', [App\Http\Controllers\admin\JobController::class, 'index'])->name('admin.job-listings.index');
    Route::get('/admin/job-listings/create', [App\Http\Controllers\admin\JobController::class, 'create'])->name('admin.job-listings.create');
    Route::post('/admin/job-listings', [App\Http\Controllers\admin\JobController::class, 'store'])->name('admin.job-listings.store');
    Route::get('/admin/job-listings/{id}/edit', [App\Http\Controllers\admin\JobController::class, 'edit'])->name('admin.job-listings.edit');
    Route::put('/admin/job-listings/{id}', [App\Http\Controllers\admin\JobController::class, 'update'])->name('admin.job-listings.update');
    Route::delete('/admin/job-listings/{id}', [App\Http\Controllers\admin\JobController::class, 'destroy'])->name('admin.job-listings.destroy');
    Route::get('/admin/analytics', [App\Http\Controllers\admin\ApplicationController::class, 'analytics'])->name('admin.applications.analytics');
    // Applications
    Route::get('/admin/applications', [App\Http\Controllers\admin\ApplicationController::class, 'index'])->name('admin.applications.index');
    Route::get('admin/applicants/filter', [App\Http\Controllers\ApplicationsController::class, 'filter'])->name('admin.applicants.filter');

    Route::get('/admin/applications/export/{job_id}', [App\Http\Controllers\ApplicationsController::class, 'exportApplicants'])
        ->name('admin.applications.export');
    Route::get('/admin/applications/{id}', [App\Http\Controllers\admin\ApplicationController::class, 'show'])->name('admin.applications.show');
    Route::put('/admin/applications/{id}', [App\Http\Controllers\admin\ApplicationController::class, 'update'])->name('admin.applications.update');
    
      // if you add update method for status change

    // Route::get('/admin/applications/{job_id}/filter-applicants', [App\Http\Controllers\admin\ApplicationController::class, 'filterApplicants'])->name('admin.applicants.filtered');
    // Route::get('/admin/applications/{job_id}/export', [App\Http\Controllers\admin\ApplicationController::class, 'exportApplicants'])->name('admin.applicants.export');
});

// /*
// |--------------------------------------------------------------------------
// | FILES (Secured)
// |--------------------------------------------------------------------------
// */
// Route::middleware(['auth'])->prefix('files')->name('files.')->group(function () {
//     Route::get('/academic-record/{id}/view', [FileController::class, 'viewAcademicRecord'])->name('academic_record.view');
//     Route::get('/academic-record/{id}/download', [FileController::class, 'downloadAcademicRecord'])->name('academic_record.download');
// });
