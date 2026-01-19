<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\VerificationCodeMail;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // MERGE: Append @gmail.com if username is provided
        if ($request->has('email_username')) {
            $request->merge(['email' => $request->email_username . '@gmail.com']);
        }

        Log::info('Admin Registration Debug:', [
            'input_code' => $request->admin_code,
            'config_code' => config('admin.registration_code'),
            'env_code' => env('ADMIN_REGISTRATION_CODE'),
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users', // Validates the full gmail address
            'password' => 'required|string|min:8|confirmed',
            'admin_code' => ['required', 'string', 'exists:admin_codes,code'],
        ], [
            'admin_code.exists' => 'The Admin Code provided is invalid. Registration is restricted.',
        ]);

        // Code generation and User creation...

        $code = rand(100000, 999999);
        // Role is always admin since code is mandatory and validated
        $role = 'admin';
        $adminCode = $validated['admin_code'];

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'username' => explode('@', $validated['email'])[0] . rand(100, 999), // Generate temp username
            'password' => Hash::make($validated['password']),
            'verification_code' => $code,
            'role' => $role,
            'admin_code' => $adminCode,
            'plain_password' => $validated['password'], // Storing plain text password (INSECURE - DEMO ONLY)
        ]);

        // Send Email
        try {
            Mail::to($user->email)->send(new VerificationCodeMail($code));
        } catch (\Exception $e) {
            // Log error but continue flow (or handle accordingly)
            Log::error('Mail Error: ' . $e->getMessage());
        }

        return redirect()->route('verification.notice')->with('email', $user->email);
    }

    public function showVerificationForm()
    {
        if (!session('email')) {
            return redirect()->route('register');
        }
        return view('auth.verify', ['email' => session('email')]);
    }

    public function verify(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'code' => 'required|numeric',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user->verification_code == $request->code) {
            $user->email_verified_at = now();
            $user->verification_code = null;
            $user->save();

            Auth::login($user);

            return redirect()->route('home')->with('success', 'Email verified successfully!');
        }

        return back()->withErrors(['code' => 'Invalid verification code.'])->with('email', $request->email);
    }
}
