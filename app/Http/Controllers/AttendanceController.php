<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Session;
use App\Models\User;
use App\Models\Attendance;

class AttendanceController extends Controller
{
    public function sessionAttendance($sessionId)
    {
        $session = Session::with(['plan', 'attendances.user'])->findOrFail($sessionId);

        // ✅ Get members who have active membership for the session plan
        $members = User::whereHas('memberships', function ($q) use ($session) {
                $q->where('plan_id', $session->plan_id)
                  ->whereDate('end_date', '>=', now());
            })
            ->get();

        // ✅ If no members found (no active plan), still include the session's assigned member
        if ($members->isEmpty() && $session->member) {
            $members = collect([$session->member]);
        }

        $existing = $session->attendances->keyBy('user_id');

        return view('trainer.attendance', compact('session', 'members', 'existing'));
    }

    public function mark(Request $r, $sessionId)
    {
        $r->validate([
            'attendances' => 'required|array',
            'attendances.*' => 'required|string'
        ]);

        $session = Session::findOrFail($sessionId);

        foreach ($r->attendances as $userId => $status) {
            Attendance::updateOrCreate(
                ['session_id' => $session->id, 'user_id' => $userId],
                ['status' => strtolower(trim($status))]
            );
        }

        return back()->with('success', 'Attendance marked successfully.');
    }

    public function adminIndex()
    {
        $sessions = Session::with('plan', 'trainer')
            ->orderBy('date', 'desc')
            ->get();

        return view('admin.attendance.index', compact('sessions'));
    }

    public function viewSessionAttendance($sessionId)
    {
        $session = Session::with('attendances.user', 'plan', 'trainer')->findOrFail($sessionId);

        $attendances = $session->attendances;

        return view('admin.attendance.view', compact('session', 'attendances'));
    }

    public function memberAttendance()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Please log in first.');
        }

        $attendances = Attendance::with(['session.plan', 'session.trainer'])
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->get();

        return view('member.attendance', compact('attendances'));
    }
}
