@extends('layouts.app')

@section('title', 'Create Trainer PDF Plan')

@section('content')
<div class="main-section">
    <div class="card shadow-lg border-0 rounded-4 p-4">
        <h2 class="fw-bold text-center text-primary mb-4">
            <i class="fas fa-dumbbell me-2"></i> Create & Send Workout / Diet Plan
        </h2>

        @if($errors->any())
            <div class="alert alert-danger rounded-3">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('trainer_pdf_plans.store') }}" method="POST" class="row g-3">
            @csrf
            <input type="hidden" name="trainer_id" value="{{ auth()->id() }}">

            <div class="col-md-6">
                <label class="form-label fw-semibold">Select Member</label>
                <select name="member_id" class="form-select shadow-sm" required>
                    <option value="">-- Select Member --</option>
                    @foreach($members as $member)
                        <option value="{{ $member->id }}">{{ $member->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Plan Type</label>
                <select name="plan_type" class="form-select shadow-sm" required>
                    <option value="Workout">Workout</option>
                    <option value="Diet">Diet</option>
                </select>
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Plan Title</label>
                <input type="text" name="title" class="form-control shadow-sm" placeholder="e.g. 4-Week Muscle Gain Plan" required>
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Short Description</label>
                <textarea name="description" rows="2" class="form-control shadow-sm" placeholder="Brief overview of the plan" required></textarea>
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Detailed Plan</label>

                <div class="d-flex gap-2 mb-2">
                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="fillTemplate('workout')">
                        <i class="fas fa-dumbbell me-1"></i> Use Workout Template
                    </button>
                    <button type="button" class="btn btn-outline-success btn-sm" onclick="fillTemplate('diet')">
                        <i class="fas fa-apple-alt me-1"></i> Use Diet Template
                    </button>
                </div>

                <textarea id="detailed_plan" name="detailed_plan" rows="10" class="form-control shadow-sm" placeholder="Enter daily workout or diet details..." required></textarea>
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill shadow">
                    <i class="fas fa-paper-plane me-2"></i> Create & Send PDF
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ================== STYLE ================== --}}
<style>
    .main-section {
        padding: 40px 60px;
        background: linear-gradient(135deg, #0d1b2a, #1b263b, #415a77);
        min-height: 100vh;
        font-family: 'Poppins', sans-serif;
    }

    .card {
        background-color: #f8f9fa;
    }

    .form-label {
        color: #001233;
        font-size: 0.95rem;
    }

    .form-control, .form-select {
        border-radius: 10px;
        border: 1px solid #ced4da;
        transition: all 0.2s ease-in-out;
    }

    .form-control:focus, .form-select:focus {
        border-color: #0056b3;
        box-shadow: 0 0 6px rgba(0, 86, 179, 0.25);
    }

    .btn-primary {
        background: #001233;
        border: none;
        transition: 0.3s ease;
    }

    .btn-primary:hover {
        background: #003366;
        transform: scale(1.03);
    }

    .alert-danger {
        background: #ffe5e5;
        color: #b30000;
        border: none;
    }
</style>

{{-- ================== SCRIPT ================== --}}
<script>
function fillTemplate(type) {
    const workout = `**4-Week Muscle Gain Workout Plan**

**Goal:** Build lean muscle and improve overall strength.

---

### Week 1–4 Schedule

**Day 1 – Chest & Triceps**
- Bench Press: 4 sets x 10 reps  
- Incline Dumbbell Press: 3 sets x 12 reps  
- Tricep Dips: 3 sets x 10 reps  
- Cable Pushdowns: 3 sets x 15 reps

**Day 2 – Back & Biceps**
- Pull-Ups: 4 sets to failure  
- Barbell Rows: 4 sets x 10 reps  
- Bicep Curls: 3 sets x 12 reps  
- Hammer Curls: 3 sets x 12 reps

**Day 3 – Rest / Active Recovery**

**Day 4 – Legs & Core**
- Squats: 4 sets x 10 reps  
- Lunges: 3 sets x 12 reps (each leg)  
- Leg Press: 3 sets x 15 reps  
- Plank: 3 sets x 1 min hold

**Day 5 – Shoulders & Abs**
- Shoulder Press: 4 sets x 10 reps  
- Lateral Raises: 3 sets x 15 reps  
- Reverse Fly: 3 sets x 12 reps  
- Hanging Leg Raises: 3 sets x 15 reps

**Day 6 – Cardio + Mobility**
- 30 mins moderate cardio  
- 15 mins stretching

**Day 7 – Rest**

---

**Notes:**  
• Increase weights gradually each week.  
• Focus on form, hydration, and 7–8 hours of sleep.  
• Include a protein-rich diet to complement the plan.`;

    const diet = `**7-Day Balanced Diet Plan for Muscle Gain**

**Goal:** Support lean muscle growth and maintain energy levels.

---

### Daily Nutrition Target
- Calories: 2500–2800 kcal  
- Protein: 1.6–2.0 g per kg body weight  
- Carbs: 50–55% of total calories  
- Fats: 20–25% of total calories

---

### **Sample Daily Schedule**

**Breakfast (8:00 AM)**
- 4 boiled eggs (2 yolks)  
- Oats with milk & banana  
- Almonds (10 pcs)

**Mid-Morning Snack (10:30 AM)**
- Protein shake or Greek yogurt  
- Apple or orange

**Lunch (1:00 PM)**
- Grilled chicken breast (150g) / paneer  
- Brown rice (1 cup)  
- Mixed vegetables + green salad

**Evening Snack (4:00 PM)**
- Handful of nuts + black coffee  
- Boiled sweet potato (small)

**Pre-Workout (6:00 PM)**
- Banana + black coffee or pre-workout supplement

**Post-Workout (7:30 PM)**
- Protein shake with water or milk

**Dinner (9:00 PM)**
- Baked fish / paneer + vegetables  
- 1 multigrain roti or small portion of rice

**Before Bed (10:30 PM)**
- Low-fat milk or casein protein shake

---

**Hydration:**  
Drink at least 3–4 liters of water daily.  

**Supplements (Optional):**  
Whey Protein, Creatine (5g/day), Multivitamin, Omega-3.

---

**Tips:**  
• Avoid processed foods and sugar.  
• Prioritize whole grains, lean proteins, and healthy fats.  
• Adjust calorie intake based on progress.`;

    document.getElementById('detailed_plan').value = type === 'workout' ? workout : diet;
}
</script>
@endsection
