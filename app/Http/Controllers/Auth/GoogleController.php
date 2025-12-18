<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class GoogleController extends Controller
{
    /**
     * Redirect the user to the Google authentication page.
     *
     * @return \Illuminate\Http\Response
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Obtain the user information from Google.
     *
     * @return \Illuminate\Http\Response
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            // Check if user already exists
            $user = User::where('google_id', $googleUser->id)->first();
            
            if ($user) {
                // User already exists, log them in
                Auth::login($user);
                return redirect()->intended('/dashboard');
            } else {
                // Check if user exists with the same email
                $existingUser = User::where('email', $googleUser->email)->first();
                
                if ($existingUser) {
                    // Update existing user with Google ID
                    $existingUser->google_id = $googleUser->id;
                    $existingUser->save();
                    Auth::login($existingUser);
                    return redirect()->intended('/dashboard');
                } else {
                    // Create new user
                    $newUser = User::create([
                        'name' => $googleUser->name,
                        'email' => $googleUser->email,
                        'google_id' => $googleUser->id,
                        'password' => Hash::make(uniqid()), // Random password since they'll use Google to login
                        'role' => 'customer', // Default role
                        'credit' => 1000.00, // Default credit
                    ]);
                    
                    Auth::login($newUser);
                    return redirect()->intended('/dashboard');
                }
            }
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Google Login Error: ' . $e->getMessage());
            return redirect('/login')->with('error', 'Failed to login using Google. Please try again.');
        }
    }
}