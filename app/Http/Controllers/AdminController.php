<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Plan;
use App\Models\Gym;
use App\Models\Session;
use App\Models\Membership;
use App\Models\Attendance;
use Illuminate\Support\Facades\Mail;
use App\Mail\AnnouncementMail;
use App\Models\TrainerAttendance;
use Carbon\Carbon;

class AdminController extends Controller
{
   
    public function dashboard()
    {
        $totalMembers = User::whereHas('role', fn($q) => $q->where('name', 'Member'))->count();
        $totalTrainers = User::whereHas('role', fn($q) => $q->where('name', 'Trainer'))->count();
        $totalPlans = Plan::count();
        $upcomingSessions = Session::whereDate('date', '>=', now())->count();

        $totalAttendanceMarked = Attendance::count();
        $totalAttendancePossible = ($totalMembers > 0 && Session::count() > 0)
            ? $totalMembers * Session::count()
            : 0;

        $attendancePercent = $totalAttendancePossible > 0
            ? round(($totalAttendanceMarked / $totalAttendancePossible) * 100, 2)
            : 0;

        return view('admin.dashboard', compact(
            'totalMembers',
            'totalTrainers',
            'totalPlans',
            'upcomingSessions',
            'attendancePercent'
        ));
    }


    public function plans()
    {
        return view('admin.plans', ['plans' => Plan::all()]);
    }

    public function storePlan(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'sessions_allowed' => 'required|integer|min:1',
        ]);

        Plan::create($request->only(['title', 'description', 'price', 'duration_days', 'sessions_allowed']));

        return redirect()->back()->with('success', 'Plan added successfully!');
    }

    public function updatePlan(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'sessions_allowed' => 'required|integer|min:1',
        ]);

        $plan = Plan::findOrFail($id);
        $plan->update($request->only(['title', 'description', 'price', 'duration_days', 'sessions_allowed']));

        return redirect()->route('admin.plans')->with('success', 'Plan updated successfully!');
    }

    public function deletePlan($id)
    {
        Plan::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Plan deleted successfully!');
    }

   
    public function memberships()
    {
        $memberships = Membership::with(['user', 'plan'])->get();
         $recentActivities = Membership::with(['plan', 'user'])
            ->where('created_at', '>=', Carbon::now()->subDay()) 
            ->get()
            ->map(function ($membership) {
                return (object)[
                    'plan_title' => $membership->plan->title ?? 'N/A',
                    'user_name'  => ucfirst($membership->user->name ?? 'Unknown User'),
                    'time_ago'   => $membership->created_at->diffForHumans(),
                ];
            });
        return view('admin.memberships', compact('memberships', 'recentActivities'));
    }

    public function deleteMembership($id)
    {
        $membership = Membership::findOrFail($id);
        $membership->delete();

        return redirect()->route('admin.memberships')->with('success', 'Membership deleted successfully!');
    }


    public function showTrainers()
    {
        $trainers = User::whereHas('role', fn($q) => $q->where('name', 'Trainer'))
            ->with('trainerProfile')
            ->get();

        return view('admin.trainers', compact('trainers'));
    }

    public function deleteTrainer($id)
    {
        $trainer = User::whereHas('role', fn($q) => $q->where('name', 'Trainer'))
            ->findOrFail($id);

        if ($trainer->trainerProfile) {
            $trainer->trainerProfile->delete();
        }

        $trainer->delete();

        return redirect()->route('admin.trainers')->with('success', 'Trainer deleted successfully!');
    }

    
    public function toggleTrainerStatus($id)
    {
        $trainer = User::findOrFail($id);

       
        if ($trainer->role && $trainer->role->name !== 'Trainer') {
            return back()->with('error', 'Only trainers can be toggled.');
        }

        $trainer->is_active = !$trainer->is_active;
        $trainer->save();

        $status = $trainer->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "Trainer has been {$status} successfully!");
    }


    public function showMailForm()
    {
        $members = User::whereHas('role', fn($q) => $q->where('name', 'Member'))->get();
        $trainers = User::whereHas('role', fn($q) => $q->where('name', 'Trainer'))->get();

        return view('admin.send_mail', compact('members', 'trainers'));
    }

    public function sendWelcomeMail(Request $request)
    {
        $request->validate([
            'recipient_type' => 'nullable|string|in:member,trainer,all',
            'recipient_id' => 'nullable|string',
            'subject' => 'required|string|max:255',
            'custom_message' => 'required|string|min:3',
        ]);

        $recipients = collect();

       
        if ($request->filled('recipient_id')) {
            [$type, $id] = explode('-', $request->recipient_id);
            $recipients = User::where('id', $id)->get();
        }
        
        elseif ($request->filled('recipient_type')) {
            if ($request->recipient_type === 'member') {
                $recipients = User::whereHas('role', fn($q) => $q->where('name', 'Member'))->get();
            } elseif ($request->recipient_type === 'trainer') {
                $recipients = User::whereHas('role', fn($q) => $q->where('name', 'Trainer'))->get();
            } elseif ($request->recipient_type === 'all') {
                $recipients = User::whereHas('role', fn($q) => $q->whereIn('name', ['Member', 'Trainer']))->get();
            }
        }
     
        else {
            $recipients = User::whereHas('role', fn($q) => $q->whereIn('name', ['Member', 'Trainer']))->get();
        }

        if ($recipients->isEmpty()) {
            return back()->with('error', 'No recipients found for your selection.');
        }

        foreach ($recipients as $user) {
            Mail::to($user->email)->send(new AnnouncementMail(
                $request->subject,
                $request->custom_message,
                $user->name
            ));
        }

        return back()->with('success', 'Email sent successfully!');
    }

   
    public function showBroadcastPanel()
    {
        $members = User::whereHas('role', fn($q) => $q->where('name', 'Member'))->get();
        $trainers = User::whereHas('role', fn($q) => $q->where('name', 'Trainer'))->get();
        return view('admin.broadcast', compact('members', 'trainers'));
    }

    public function sendBroadcast(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'nullable|string',
        ]);

        $recipients = collect();

        if ($request->type === 'all_members') {
            $recipients = User::whereHas('role', fn($q) => $q->where('name', 'Member'))->get();
        } elseif ($request->type === 'all_trainers') {
            $recipients = User::whereHas('role', fn($q) => $q->where('name', 'Trainer'))->get();
        } elseif ($request->type === 'custom' && $request->has('recipients')) {
            $recipients = User::whereIn('id', $request->recipients)->get();
        } else {
            // Default → send to all
            $recipients = User::whereHas('role', fn($q) => $q->whereIn('name', ['Member', 'Trainer']))->get();
        }

        if ($recipients->isEmpty()) {
            return back()->with('error', 'No recipients found.');
        }

        foreach ($recipients as $user) {
            Mail::to($user->email)->send(new AnnouncementMail(
                $request->subject,
                $request->message,
                $user->name
            ));
        }

        return back()->with('success', 'Broadcast message sent successfully!');
    }








    
}
