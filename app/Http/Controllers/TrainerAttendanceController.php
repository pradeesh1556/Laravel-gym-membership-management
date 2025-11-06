<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TrainerAttendance;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TrainerAttendanceController extends Controller
{
    // Trainer: Mark their own attendance
    public function markToday()
    {
        $trainer = Auth::user();

        if ($trainer->role->name !== 'Trainer') {
            abort(403, 'Unauthorized');
        }

        TrainerAttendance::updateOrCreate(
            [
                'trainer_id' => $trainer->id,
                'date' => Carbon::today(),
            ],
            [
                'status' => 'present',
            ]
        );

        return redirect()->back()->with('success', 'Your attendance has been marked for today.');
    }

    // Trainer: View their attendance records
    public function myAttendance()
    {
        $trainer = Auth::user();
        $attendances = TrainerAttendance::where('trainer_id', $trainer->id)
            ->orderBy('date', 'desc')
            ->get();

        return view('trainer.trainer_attendance', compact('attendances', 'trainer'));
    }

    // Admin: View all trainers' attendance
    public function adminIndex()
    {
        $attendances = TrainerAttendance::with('trainer')
            ->orderBy('date', 'desc')
            ->get();

        return view('admin.trainer_attendance', compact('attendances'));
    }

    
}
