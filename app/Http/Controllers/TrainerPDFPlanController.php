<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TrainerPDFPlan;
use App\Models\User;
use App\Mail\TrainerPlanMail;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;

class TrainerPDFPlanController extends Controller
{
    public function index()
    {
        $plans = TrainerPDFPlan::with(['trainer', 'member'])->latest()->get();
        return view('trainer_pdf_plans.index', compact('plans'));
    }

    public function create()
    {
        
        $members = User::whereHas('role', function ($q) {
            $q->where('name', 'Member');
        })->get();

        return view('trainer_pdf_plans.create', compact('members'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'trainer_id' => 'required|exists:users,id',
            'member_id' => 'required|exists:users,id',
            'plan_type' => 'required|string',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'detailed_plan' => 'required|string',
        ]);

        $plan = TrainerPDFPlan::create($request->all());
        $member = User::find($request->member_id);

      
        $pdf = Pdf::loadView('trainer_pdf_plans.pdf', compact('plan', 'member'));
        $filePath = storage_path('app/public/trainer_plans/plan_'.$plan->id.'.pdf');
        $pdf->save($filePath);

        Mail::to($member->email)->send(new TrainerPlanMail($member->name, $filePath));

        return redirect()->route('trainer_pdf_plans.index')->with('success', 'Plan created and emailed successfully!');
    }
}
