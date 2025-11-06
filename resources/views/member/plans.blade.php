@extends('layouts.app')
@section('title', 'Available Plans - PowerHouse Gym')

@section('content')
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    
<div class="plans-page">
    <div class="page-header">
        <h1 class="page-title">Choose Your Perfect Plan</h1>
        <p class="page-subtitle">Start your fitness journey with our flexible membership options</p>
    </div>

    <div class="plans-grid">
        @foreach($plans as $plan)
        <div class="plan-card">
            <div class="plan-header">
                <h3 class="plan-name">{{ $plan->name }}</h3>
                <div class="plan-price">₹{{ $plan->price }}</div>
            </div>
            <p class="plan-description">{{ $plan->description }}</p>
            <div class="plan-features">
                <div class="feature">
                    <i class="fas fa-calendar"></i>
                    <span>{{ $plan->duration_days }} Days</span>
                </div>
                <div class="feature">
                    <i class="fas fa-dumbbell"></i>
                    <span>{{ $plan->sessions_allowed }} Sessions</span>
                </div>
            </div>
            <a href="{{ route('member.plans.join', $plan->id) }}" class="join-btn">
                Join Now
            </a>
        </div>
        @endforeach
    </div>
</div>

<style>
.plans-page {
    padding: 40px 20px;
    background: linear-gradient(135deg, #0f1a2e 0%, #1a2a40 50%, #0f1a2e 100%);
    min-height: 100vh;
}

.page-header {
    text-align: center;
    margin-bottom: 50px;
}

.page-title {
    color: #fff;
    font-weight: 700;
    font-size: 2.5rem;
    margin-bottom: 15px;
}

.page-subtitle {
    color: #a0c5ff;
    font-size: 1.1rem;
    max-width: 600px;
    margin: 0 auto;
}

.plans-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 30px;
    max-width: 1200px;
    margin: 0 auto;
}

.plan-card {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    padding: 30px;
    text-align: center;
    transition: all 0.3s ease;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    display: flex;
    flex-direction: column;
    height: 100%;
}

.plan-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 40px rgba(0, 123, 255, 0.2);
}

.plan-header {
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 2px solid #f0f0f0;
}

.plan-name {
    color: #007bff;
    font-weight: 700;
    font-size: 1.5rem;
    margin-bottom: 10px;
}

.plan-price {
    color: #28a745;
    font-size: 2.2rem;
    font-weight: 800;
}

.plan-description {
    color: #6c757d;
    line-height: 1.6;
    margin-bottom: 25px;
    flex-grow: 1;
}

.plan-features {
    margin: 25px 0;
}

.feature {
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 12px;
    color: #495057;
    font-weight: 500;
}

.feature i {
    color: #007bff;
    margin-right: 10px;
    width: 20px;
}

.join-btn {
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: white;
    border: none;
    padding: 15px 30px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 1rem;
    text-decoration: none;
    transition: all 0.3s ease;
    display: block;
    margin-top: auto;
}

.join-btn:hover {
    background: linear-gradient(135deg, #0056b3, #004085);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 123, 255, 0.4);
    color: white;
}

@media (max-width: 768px) {
    .plans-page {
        padding: 30px 15px;
    }
    
    .page-title {
        font-size: 2rem;
    }
    
    .plans-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .plan-card {
        padding: 25px;
    }
}

@media (max-width: 480px) {
    .page-title {
        font-size: 1.8rem;
    }
    
    .plan-price {
        font-size: 1.8rem;
    }
    
    .plan-card {
        padding: 20px;
    }
}
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
    @if(session('success')) toastr.success("{{ session('success') }}"); @endif
    @if(session('info')) toastr.info("{{ session('info') }}"); @endif
    @if(session('error')) toastr.error("{{ session('error') }}"); @endif
</script>
<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
@endsection