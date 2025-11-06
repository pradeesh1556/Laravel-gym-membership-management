<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PasswordResetController extends Controller
{
    
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

   
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('error', 'No account found with this email.');
        }

       
        return redirect()->route('password.reset', ['email' => $user->email])
                         ->with('success', 'Email found! You can reset your password.');
    }

    public function showResetForm($email)
    {
        return view('auth.reset-password', compact('email'));
    }

   
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|confirmed|min:6',
        ]);

        $user = User::where('email', $request->email)->first();

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Password reset successful! You can now log in.');
    }
}
