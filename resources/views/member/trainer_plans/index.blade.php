@extends('layouts.app')
@section('title', 'My Workout & Diet Plans')

@section('content')
<div class="plans-page">
    <div class="page-header">
        <h1 class="page-title">My Assigned Plans</h1>
        <p class="page-subtitle">Your personalized workout and diet plans from trainers</p>
    </div>

    @if($plans->isEmpty())
    <div class="empty-state">
        <i class="fas fa-clipboard-list"></i>
        <h3>No Plans Assigned Yet</h3>
        <p>Your trainer hasn't assigned any plans to you yet.</p>
    </div>
    @else
    <div class="plans-grid">
        @foreach($plans as $plan)
        <div class="plan-card">
            <div class="plan-header">
                <h3 class="plan-title">{{ $plan->title }}</h3>
                <span class="plan-type {{ $plan->plan_type }}">{{ ucfirst($plan->plan_type) }}</span>
            </div>
            <div class="plan-trainer">
                <i class="fas fa-user"></i>
                Trainer: {{ $plan->trainer->name }}
            </div>
            <p class="plan-description">{{ $plan->description }}</p>
            <div class="plan-content">
                {!! nl2br(e($plan->content)) !!}
            </div>
            <div class="plan-footer">
                <small>Created: {{ $plan->created_at->format('d M Y') }}</small>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

<style>
.plans-page {
    padding: 40px 20px;
    background: linear-gradient(135deg, #0f1a2e, #1a2a40, #0f1a2e);
    min-height: 100vh;
}

.page-header {
    text-align: center;
    margin-bottom: 50px;
}

.page-title {
    color: #fff;
    font-weight: 700;
    font-size: 2.2rem;
    margin-bottom: 10px;
}

.page-subtitle {
    color: #a0c5ff;
    font-size: 1.1rem;
}

.plans-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 30px;
    max-width: 1200px;
    margin: 0 auto;
}

.plan-card {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    border-left: 4px solid #007bff;
}

.plan-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
}

.plan-header {
    display: flex;
    justify-content: between;
    align-items: start;
    margin-bottom: 15px;
}

.plan-title {
    color: #2c3e50;
    font-weight: 700;
    font-size: 1.3rem;
    margin: 0;
    flex: 1;
}

.plan-type {
    background: #17a2b8;
    color: white;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.plan-type.workout { background: #007bff; }
.plan-type.diet { background: #28a745; }

.plan-trainer {
    color: #6c757d;
    margin-bottom: 15px;
    font-size: 0.9rem;
}

.plan-trainer i {
    color: #007bff;
    margin-right: 5px;
}

.plan-description {
    color: #495057;
    line-height: 1.5;
    margin-bottom: 15px;
}

.plan-content {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    margin: 20px 0;
    color: #495057;
    line-height: 1.6;
    border-left: 3px solid #007bff;
}

.plan-footer {
    border-top: 1px solid #e9ecef;
    padding-top: 15px;
    color: #6c757d;
    font-size: 0.85rem;
}

.empty-state {
    text-align: center;
    background: rgba(255, 255, 255, 0.95);
    border-radius: 15px;
    padding: 60px 30px;
    max-width: 500px;
    margin: 0 auto;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

.empty-state i {
    font-size: 3.5rem;
    color: #6c757d;
    margin-bottom: 20px;
}

.empty-state h3 {
    color: #2c3e50;
    margin-bottom: 15px;
}

.empty-state p {
    color: #6c757d;
    font-size: 1rem;
}

@media (max-width: 768px) {
    .plans-page {
        padding: 30px 15px;
    }
    
    .page-title {
        font-size: 1.8rem;
    }
    
    .plans-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .plan-card {
        padding: 20px;
    }
    
    .plan-header {
        flex-direction: column;
        gap: 10px;
    }
    
    .plan-type {
        align-self: flex-start;
    }
}

@media (max-width: 480px) {
    .plans-grid {
        grid-template-columns: 1fr;
    }
    
    .empty-state {
        padding: 40px 20px;
    }
}
</style>

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
@endsection