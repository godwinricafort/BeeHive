<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StudentController;
// Import the new controller you just created
use App\Http\Controllers\ScholarshipController;
use App\Http\Middleware\IsAdmin;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use App\Models\Scholarship;

// ------------------------------------------
// PUBLIC ROUTES
// ------------------------------------------

// 1. The New Landing Page (Root URL)
Route::get('/', function () {
    return view('landing');
})->name('landing');

// 2. The Original Login Page (Old Welcome File)
Route::get('/login', function () {
    return view('welcome');
})->name('login');

// Google Authentication Routes
Route::get('auth/google', [GoogleAuthController::class, 'redirect'])->name('google.login');
Route::get('auth/google/callback', [GoogleAuthController::class, 'callback']);

// Registration Routes
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

// Login & Logout
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ------------------------------------------
// EMAIL VERIFICATION ROUTES
// ------------------------------------------

// 1. The "Please Verify Your Email" Page
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

// 2. The "Resend Verification Email" Button
Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

// 3. Handle the Link Click
Route::get('/email/verify/{id}/{hash}', function (Request $request, $id, $hash) {
    $user = User::find($id);

    if (!$user) return redirect()->route('login')->with('error', 'User not found.');
    if (! $request->hasValidSignature()) return redirect()->route('login')->with('error', 'Link expired or invalid.');
    if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) return redirect()->route('login')->with('error', 'Invalid link.');

    if ($user->hasVerifiedEmail()) {
        return redirect()->route('login')->with('success', 'Email already verified. Please login.');
    }

    if ($user->markEmailAsVerified()) {
        event(new Verified($user));
    }

    return redirect()->route('login')->with('success', 'Email verified successfully! You can now login.');

})->name('verification.verify');


// ------------------------------------------
// STUDENT ROUTES (Protected)
// ------------------------------------------
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('student/home', [StudentController::class, 'index'])->name('home');
    Route::post('/student/apply/{id}', [StudentController::class, 'apply'])->name('student.apply');
    Route::get('/scholarship/{id}', [StudentController::class, 'show'])->name('scholarship.show');
    Route::get('/my-applications', [StudentController::class, 'myApplications'])->name('student.applications');
    Route::post('/student/bookmark/{id}', [StudentController::class, 'toggleBookmark'])->name('student.bookmark');
    Route::get('/my-bookmarks', [StudentController::class, 'bookmarked'])->name('student.bookmarks');

});


// ------------------------------------------
// ADMIN ROUTES (Protected)
// ------------------------------------------
Route::middleware(['auth', 'verified', IsAdmin::class])->prefix('admin')->group(function () {

    // 1. Dashboard / Registrations (Kept in AdminController)
    Route::get('/registrations', [AdminController::class, 'registrations'])->name('admin.registrations');
    Route::post('/registrations/{id}/approve', [AdminController::class, 'approveStudent'])->name('admin.registrations.approve');
    Route::delete('/registrations/{id}/reject', [AdminController::class, 'rejectStudent'])->name('admin.registrations.reject');

    // 2. Scholarship Management (MOVED TO NEW ScholarshipController)
    // Note: I changed method names to 'index', 'create', 'store' etc. to match the standard controller I gave you.

    Route::get('/scholarships', [ScholarshipController::class, 'index'])->name('admin.scholarships');

    Route::get('/scholarships/create', [ScholarshipController::class, 'create'])->name('admin.scholarships.create');

    Route::post('/scholarships', [ScholarshipController::class, 'store'])->name('admin.scholarships.store');

    Route::get('/scholarships/{id}/edit', [ScholarshipController::class, 'edit'])->name('admin.scholarships.edit');

    Route::put('/scholarships/{id}', [ScholarshipController::class, 'update'])->name('admin.scholarships.update');

    Route::delete('/scholarships/{id}', [ScholarshipController::class, 'destroy'])->name('admin.scholarships.destroy');

    // 3. NEW ROUTES FOR APPLICANTS
    Route::get('/scholarships/{id}/applicants', [ScholarshipController::class, 'applicants'])
        ->name('admin.scholarships.applicants');

    Route::post('/scholarships/{scholarship_id}/applicant/{user_id}/update', [ScholarshipController::class, 'updateStatus'])
        ->name('admin.scholarships.updateStatus');

});
