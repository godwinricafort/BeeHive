<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Events\Registered;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Show the Register Form
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Handle the Registration Logic
    public function register(Request $request)
    {
        // 1. Define your "Safe" School Domains
        $schoolDomains = ['g.batstate-u.edu.ph', 'up.edu.ph', 'ust.edu.ph', 'dlsu.edu.ph', 'pup.edu.ph'];

        // 2. CLEAN THE INPUT (Crucial Step!)
        // This fixes the issue where "MyEmail@G.BatState..." fails.
        $cleanEmail = strtolower(trim($request->email));

        // 3. Extract the domain safely from the CLEAN email
        $emailDomain = substr(strrchr($cleanEmail, "@"), 1);
        
        // 4. Check if it matches
        $isSchoolEmail = in_array($emailDomain, $schoolDomains);

        // 5. Validation Rules
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ];

        // Only require proof if it's NOT a school email
        if (!$isSchoolEmail) {
            $rules['school_id'] = 'required|image|max:2048';
        }

        $request->validate($rules);

        // 6. Handle File Upload
        $proofPath = null;
        if ($request->hasFile('school_id')) {
            $proofPath = $request->file('school_id')->store('ids', 'public');
        }

        // 7. Create the User using the CLEAN EMAIL
        $user = User::create([
            'name' => $request->name,
            'email' => $cleanEmail, // <--- Using the lowercase/trimmed version
            'password' => Hash::make($request->password),
            'id_proof_path' => $proofPath,
            'is_student_verified' => $isSchoolEmail, // True if school email, False if not
        ]);

        // 8. Redirect
        $user->sendEmailVerificationNotification();

        if ($isSchoolEmail) {
            return redirect()->route('login')->with('success', 'School email detected! You are auto-verified. Please check your email.');
        } else {
            return redirect()->route('login')->with('success', 'Registration successful! Your ID is under review.');
        }
    }

    // Handle Login Submission
    public function login(Request $request)
    {
        // 1. Validate Input
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Attempt Login
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // If ADMIN, send to Scholarships List
            if (Auth::user()->is_admin) {
                return redirect()->route('admin.scholarships');
            }

            // If the user is a STUDENT, send them to the standard Home Page
            return redirect()->route('home');
        }

        // 3. Failed Login
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    // Handle Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}