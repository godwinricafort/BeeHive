<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController; 
use App\Http\Controllers\StudentController;
use App\Http\Middleware\IsAdmin;          
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use App\Models\Scholarship;

// ------------------------------------------
// PUBLIC ROUTES
// ------------------------------------------

Route::get('/', function () {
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
    
    // UPDATED: Points to StudentController but keeps the name 'home'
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
    
    // 1. Dashboard / Registrations
    Route::get('/registrations', [AdminController::class, 'registrations'])->name('admin.registrations');
    Route::post('/registrations/{id}/approve', [AdminController::class, 'approveStudent'])->name('admin.registrations.approve');
    Route::delete('/registrations/{id}/reject', [AdminController::class, 'rejectStudent'])->name('admin.registrations.reject');    
    
    // 2. Scholarship Management (List)
    Route::get('/scholarships', [AdminController::class, 'scholarships'])->name('admin.scholarships');

    // 3. Create New Scholarship (Form)
    Route::get('/scholarships/create', [AdminController::class, 'create'])->name('admin.scholarships.create');

    // 4. Store New Scholarship (Save to DB)
    Route::post('/scholarships', [AdminController::class, 'store'])->name('admin.scholarships.store');

    // 5. Edit Scholarship (Show the Form pre-filled)
    Route::get('/scholarships/{id}/edit', [AdminController::class, 'edit'])->name('admin.scholarships.edit');

    // 6. Update Scholarship (Save the changes)
    Route::put('/scholarships/{id}', [AdminController::class, 'update'])->name('admin.scholarships.update');

    // 7. Delete Scholarship (Remove from DB)
    Route::delete('/scholarships/{id}', [AdminController::class, 'destroy'])->name('admin.scholarships.destroy');

});