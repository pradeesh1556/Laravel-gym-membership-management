<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Session;
use App\Models\Plan;
use App\Models\User;

class SessionController extends Controller
{
    public function index()
    {
        $sessions = Session::with(['plan', 'trainer', 'member'])
            ->orderBy('date', 'desc')
            ->get();

        return view('admin.sessions.index', compact('sessions'));
    }

    public function create()
    {
        $plans = Plan::all();
        $trainers = User::whereHas('role', fn($q) => $q->where('name', 'Trainer'))->get();
        $members = User::whereHas('role', fn($q) => $q->where('name', 'Member'))->get();

        return view('admin.sessions.create', compact('plans', 'trainers', 'members'));
    }

    public function store(Request $r)
    {
        $r->validate([
            'member_id' => 'required|exists:users,id',
            'plan_id' => 'required|exists:plans,id',
            'trainer_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ]);

        Session::create($r->only('member_id', 'plan_id', 'trainer_id', 'date', 'start_time', 'end_time'));

        return redirect()->route('admin.sessions')->with('success', 'Session assigned successfully!');
    }

    public function edit(Session $session)
    {
        $plans = Plan::all();
        $trainers = User::whereHas('role', fn($q) => $q->where('name', 'Trainer'))->get();
        $members = User::whereHas('role', fn($q) => $q->where('name', 'Member'))->get();

        return view('admin.sessions.edit', compact('session', 'plans', 'trainers', 'members'));
    }

    public function update(Request $r, Session $session)
    {
        $r->validate([
            'member_id' => 'required|exists:users,id',
            'plan_id' => 'required|exists:plans,id',
            'trainer_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ]);

        $session->update($r->only('member_id', 'plan_id', 'trainer_id', 'date', 'start_time', 'end_time'));

        return redirect()->route('admin.sessions')->with('success', 'Session updated successfully!');
    }

    public function destroy(Session $session)
    {
        $session->delete();
        return redirect()->route('admin.sessions')->with('success', 'Session deleted successfully!');
    }
}
