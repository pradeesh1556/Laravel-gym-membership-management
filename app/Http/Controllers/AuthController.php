<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Models\Role;
use App\Models\Plan;
use App\Models\Membership;
use App\Mail\WelcomeMemberMail;

class AuthController extends Controller
{
    
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectToRole(Auth::user());
        }
        return view('auth.login');
    }

  
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $user = Auth::user();

           
            if (!$user->is_active) {
                Auth::logout();
                return back()
                    ->withErrors(['email' => 'Your account is inactive. Please contact the admin.'])
                    ->withInput();
            }

            return $this->redirectToRole($user);
        }

        return back()
            ->withErrors(['email' => 'Invalid email or password.'])
            ->withInput();
    }

   
    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectToRole(Auth::user());
        }
        return view('auth.register');
    }

  
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => [
                'required',
                'string',
                'email',
                'regex:/^[a-zA-Z0-9._%+-]+@(gmail\.com|yahoo\.com|outlook\.com)$/i',
                'unique:users,email'
            ],
            'password' => 'required|confirmed|min:6',
            'role' => 'required|string|in:Member,Trainer,Admin',
        ]);

        $role = Role::firstOrCreate(['name' => $request->role]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $role->id,
            'is_active' => true,
        ]);

        
        if ($request->role === 'Member') {
            Mail::to($user->email)->send(new WelcomeMemberMail($user->name));
        }

        return redirect()
            ->route('login')
            ->with('success', 'Registration successful! Please login.');
    }

  
    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'You have been logged out.');
    }

  
    public function home()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        return view('home', compact('user'));
    }

   
    private function redirectToRole($user, $message = null)
    {
        $role = $user->role->name ?? 'Member';

        switch ($role) {
            case 'Admin':
                return redirect()->route('admin.dashboard')->with('success', $message);
            case 'Trainer':
                return redirect()->route('trainer.dashboard')->with('success', $message);
            default:
                return redirect()->route('home')->with('success', $message);
        }
    }
}
