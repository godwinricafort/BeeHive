<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    // 1. Redirect the user to Google
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    // 2. Handle the callback from Google
    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // Check if this user already exists
            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {
                // If not, create a new user
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'password' => null, // No password needed
                ]);
            } else {
                // If exists, update their google_id just in case
                $user->update(['google_id' => $googleUser->getId()]);
            }

            // Log the user in
            Auth::login($user);

            return redirect()->route('home'); // Redirect to home page

        } catch (\Exception $e) {
            return redirect('/')->with('error', 'Something went wrong!');
        }
    }
}