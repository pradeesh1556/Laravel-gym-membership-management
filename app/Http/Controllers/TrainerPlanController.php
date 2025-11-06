<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TrainerPlan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class TrainerPlanController extends Controller
{
   
    public function index()
    {
        
        $plans = TrainerPlan::where('trainer_id', Auth::id())
            ->with('member') // eager load member relationship
            ->latest()
            ->get();

        return view('trainer.trainer_plans.index', compact('plans'));
    }

  
    public function create()
    {
      
        $members = User::whereHas('role', function ($q) {
            $q->where('name', 'Member');
        })->get();

        return view('trainer.trainer_plans.create', compact('members'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id'   => 'required|exists:users,id',
            'plan_type'   => 'required|in:workout,diet',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'content'     => 'nullable|string',
        ]);

        TrainerPlan::create([
            'trainer_id'  => Auth::id(),
            'member_id'   => $validated['member_id'],
            'plan_type'   => $validated['plan_type'],
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? null,
            'content'     => $validated['content'] ?? null,
        ]);

        return redirect()
            ->route('trainer.trainer_plans.index')
            ->with('success', 'Plan created successfully!');
    }

    
    public function memberPlans()
    {
        
        $plans = TrainerPlan::where('member_id', Auth::id())
            ->with('trainer')
            ->latest()
            ->get();

        return view('member.trainer_plans.index', compact('plans'));
    }
}
