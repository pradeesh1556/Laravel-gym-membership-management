<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use App\Models\Plan;
use App\Models\Membership;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Please log in first.');
        }

        $memberships = Membership::where('user_id', $user->id)
            ->with('plan')
            ->latest()
            ->get();

        return view('member.dashboard', compact('user', 'memberships'));
    }

    public function plans()
    {
        $plans = Plan::all();
        return view('member.plans', compact('plans'));
    }

    public function joinPlan($id)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Please log in first.');
        }

        $plan = Plan::findOrFail($id);

        // ✅ Check if user already has any active plan
        $activeMembership = Membership::where('user_id', $user->id)
            ->whereDate('end_date', '>=', now())
            ->first();

        if ($activeMembership) {
            // Show alert popup in Blade
            return redirect()->route('member.plans')->with('info', 'You already have an active membership plan!');
        }

        // ✅ Create new membership
        Membership::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'start_date' => now(),
            'end_date' => now()->addDays($plan->duration_days),
            'sessions_remaining' => $plan->sessions_allowed,
        ]);

        // ✅ Update user table safely (only if columns exist)
        if (Schema::hasColumn('users', 'active_plan_id')) {
            $user->active_plan_id = $plan->id;
        }

        if (Schema::hasColumn('users', 'remaining_sessions')) {
            $user->remaining_sessions = $plan->sessions_allowed;
        }
        User::find($user->id)->save();

        return redirect()->route('member.dashboard')->with('success', 'Plan joined successfully!');
    }

    public function profile()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Please log in first.');
        }

        return view('member.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::id();

        $request->validate([
            'name' => 'required|string|max:255',
            'gender' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'address' => 'nullable|string|max:500',
        ]);

        // ✅ Update only existing columns (avoids SQL errors)
        $data = [
            'name' => $request->name,
        ];

        if (Schema::hasColumn('users', 'gender')) {
            $data['gender'] = $request->gender;
        }
        if (Schema::hasColumn('users', 'date_of_birth')) {
            $data['date_of_birth'] = $request->date_of_birth;
        }
        if (Schema::hasColumn('users', 'address')) {
            $data['address'] = $request->address;
        }

        User::where('id', $user)->update($data);

        return redirect()->route('member.profile')->with('success', 'Profile updated successfully!');
    }
}
