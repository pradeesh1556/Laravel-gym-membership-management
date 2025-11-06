<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Session;
use App\Models\Attendance;
use App\Models\TrainerProfile;
use Carbon\Carbon;

class TrainerController extends Controller
{
    public function dashboard()
    {
        $trainer = Auth::user();
        $totalSessions = Session::where('trainer_id', $trainer->id)->count();
        $todaySessions = Session::where('trainer_id', $trainer->id)
            ->whereDate('date', Carbon::today())
            ->count();
        $attendanceCount = Attendance::whereHas('session', fn($q) => $q->where('trainer_id', $trainer->id))->count();

        return view('trainer.dashboard', compact('trainer', 'totalSessions', 'todaySessions', 'attendanceCount'));
    }

    public function mySessions()
    {
        $trainer = Auth::user();
        $sessions = Session::with(['plan', 'attendances', 'member'])
            ->where('trainer_id', $trainer->id)
            ->orderBy('date', 'asc')
            ->get();
        return view('trainer.sessions', compact('sessions', 'trainer'));
    }
    public function markAttendance(Request $request, $sessionId)
    {
        $trainer = Auth::user();
        $session = Session::where('trainer_id', $trainer->id)->findOrFail($sessionId);

        Attendance::updateOrCreate(
            ['session_id' => $session->id, 'member_id' => $session->member_id],
            ['date' => Carbon::today(), 'status' => 'present']
        );

        return redirect()->back()->with('success', 'Attendance marked successfully!');
    }

    public function profile()
    {
        $trainer = Auth::user();
        $profile = $trainer->trainerProfile;
        return view('trainer.profile', compact('trainer', 'profile'));
    }
    public function saveProfile(Request $request)
    {
        $trainer = Auth::user();
        $request->validate([
            'phone' => 'nullable|string|max:15',
            'specialization' => 'nullable|string|max:255',
        ]);

        TrainerProfile::updateOrCreate(
            ['user_id' => $trainer->id],
            ['phone' => $request->phone, 'specialization' => $request->specialization]
        );

        return redirect()->back()->with('success', 'Profile saved successfully!');
    }

    public function performanceReport()
    {
        $trainer = Auth::user();
        $sessions = Session::withCount('attendances')
            ->where('trainer_id', $trainer->id)
            ->get();

        $totalSessions = $sessions->count();
        $totalAttendance = $sessions->sum('attendances_count');
        $averageAttendance = $totalSessions > 0 ? round($totalAttendance / $totalSessions, 2) : 0;

        return view('trainer.performance', compact('trainer', 'sessions', 'totalSessions', 'totalAttendance', 'averageAttendance'));
    }
}
