@extends('layouts.app')
@section('title', 'Create Workout / Diet Plan')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #f3e5f5, #e8eaf6, #ffffff);
        font-family: 'Poppins', sans-serif;
    }

    .card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        background: #fff;
        padding: 25px;
    }

    .card h3 {
        color: #001233;
        font-weight: 700;
        font-size: 1.4rem;
        margin-bottom: 20px;
    }

    label {
        font-weight: 500;
        color: #333;
        margin-bottom: 6px;
    }

    .form-control {
        border-radius: 10px;
        border: 1px solid #ccc;
        padding: 10px 14px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #6a11cb;
        box-shadow: 0 0 6px rgba(106, 17, 203, 0.3);
    }

    .btn-primary {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
        font-weight: 600;
        letter-spacing: 0.3px;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #5b0eb7, #1b63e0);
        transform: translateY(-1px);
    }

    textarea {
        resize: none;
    }

    .container {
        max-width: 700px;
        margin-top: 50px;
        margin-bottom: 60px;
    }

    .alert {
        border-radius: 8px;
    }

    select option {
        color: #333;
    }
</style>

<div class="container">
    <div class="card">
        <h3 class="text-gradient">Create New Workout / Diet Plan</h3>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('trainer.trainer_plans.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Member</label>
                <select name="member_id" class="form-control" required>
                    <option value="">Select Member</option>
                    @foreach($members as $member)
                        <option value="{{ $member->id }}">{{ $member->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Plan Type</label>
                <select name="plan_type" id="plan_type" class="form-control" required>
                    <option value="workout">Workout</option>
                    <option value="diet">Diet</option>
                </select>
            </div>

            {{-- ✅ NEW: Template Selector --}}
            <div class="mb-3">
                <label>Choose Default Template (Optional)</label>
                <select id="templateSelector" class="form-control">
                    <option value="">-- Select Template --</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Title</label>
                <input type="text" name="title" id="title" class="form-control" required placeholder="e.g. 4-Week Muscle Gain Plan">
            </div>

            <div class="mb-3">
                <label>Short Description</label>
                <textarea name="description" id="description" class="form-control" rows="2" placeholder="Brief overview of the plan"></textarea>
            </div>

            <div class="mb-3">
                <label>Detailed Plan</label>
                <textarea name="content" id="planContent" class="form-control" rows="6" placeholder="Enter daily workout or diet details..."></textarea>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">Create Plan</button>
            </div>
        </form>
    </div>
</div>

{{-- ✅ Template Script --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const planType = document.getElementById('plan_type');
    const templateSelector = document.getElementById('templateSelector');
    const titleField = document.getElementById('title');
    const descField = document.getElementById('description');
    const contentField = document.getElementById('planContent');

    const templates = {
        workout: {
            "Beginner Full Body": {
                title: "Beginner Full Body Plan",
                description: "A simple 4-day routine for beginners focusing on all major muscle groups.",
                content: `🏋️‍♂️ **Beginner Full Body Plan**
Day 1: Squats, Bench Press, Deadlift (3 sets x 10 reps)
Day 2: Rest
Day 3: Pull-ups, Lunges, Shoulder Press (3 sets x 10 reps)
Day 4: Cardio 30 mins
Day 5: Full Body Circuit
Day 6–7: Rest`
            },
            "Fat Loss HIIT": {
                title: "Fat Loss HIIT Routine",
                description: "A high-intensity cardio workout to maximize fat burning and endurance.",
                content: ` **Fat Loss HIIT Plan**
5 rounds:
• Jump Squats (45 sec)
• Push-ups (45 sec)
• Mountain Climbers (45 sec)
• Burpees (45 sec)
Rest: 30 seconds between rounds`
            }
        },

        diet: {
            "Muscle Gain": {
                title: "Muscle Gain Diet Plan",
                description: "A balanced, high-protein meal plan designed for lean muscle growth.",
                content: ` **Muscle Gain Diet Plan**
Meal 1: Oats + Milk + Banana  
Meal 2: Boiled Eggs + Toast  
Meal 3: Chicken + Rice + Veggies  
Meal 4: Protein Shake  
Meal 5: Fish + Sweet Potato + Salad`
            },
            "Fat Loss": {
                title: "Fat Loss Diet Plan",
                description: "Low-calorie, high-nutrient meals to promote fat loss without muscle loss.",
                content: ` **Fat Loss Diet Plan**
Meal 1: Green Smoothie + Eggs  
Meal 2: Grilled Chicken + Quinoa  
Meal 3: Mixed Nuts + Greek Yogurt  
Meal 4: Tuna Salad  
Meal 5: Soup + Whole Grain Bread`
            }
        }
    };

    function loadTemplates() {
        const type = planType.value;
        templateSelector.innerHTML = '<option value="">-- Select Template --</option>';
        if (templates[type]) {
            Object.keys(templates[type]).forEach(templateName => {
                const opt = document.createElement('option');
                opt.value = templateName;
                opt.textContent = templateName;
                templateSelector.appendChild(opt);
            });
        }
    }

    planType.addEventListener('change', () => {
        loadTemplates();
        titleField.value = '';
        descField.value = '';
        contentField.value = '';
    });

    templateSelector.addEventListener('change', function() {
        const type = planType.value;
        const selected = this.value;
        if (selected && templates[type][selected]) {
            titleField.value = templates[type][selected].title;
            descField.value = templates[type][selected].description;
            contentField.value = templates[type][selected].content;
        } else {
            titleField.value = '';
            descField.value = '';
            contentField.value = '';
        }
    });

    loadTemplates();
});
</script>
@endsection
