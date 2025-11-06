@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')
@include('partials.welcome-banner')

<div class="dashboard-container mt-4">
  <div class="row g-4">

    {{-- Total Members --}}
    <div class="col-md-3">
      <a href="{{ route('admin.members') }}" class="text-decoration-none text-dark">
        <div class="stats-card card shadow-sm border-0">
          <div class="card-body text-center p-4">
            <div class="stats-icon mb-3">
              <div class="icon-wrapper bg-primary">
                <i class="fas fa-users"></i>
              </div>
            </div>
            <h2 class="stats-number text-primary mb-1">{{ $totalMembers }}</h2>
            <p class="stats-label text-muted mb-0">Total Members</p>
          </div>
        </div>
      </a>
    </div>

    {{-- Total Trainers --}}
    <div class="col-md-3">
      <a href="{{ route('admin.trainers') }}" class="text-decoration-none text-dark">
        <div class="stats-card card shadow-sm border-0">
          <div class="card-body text-center p-4">
            <div class="stats-icon mb-3">
              <div class="icon-wrapper bg-warning">
                <i class="fas fa-dumbbell"></i>
              </div>
            </div>
            <h2 class="stats-number text-warning mb-1">{{ $totalTrainers }}</h2>
            <p class="stats-label text-muted mb-0">Total Trainers</p>
          </div>
        </div>
      </a>
    </div>

    {{-- Active Plans --}}
    <div class="col-md-3">
      <a href="{{ route('admin.plans') }}" class="text-decoration-none text-dark">
        <div class="stats-card card shadow-sm border-0">
          <div class="card-body text-center p-4">
            <div class="stats-icon mb-3">
              <div class="icon-wrapper bg-danger">
                <i class="fas fa-clipboard-list"></i>
              </div>
            </div>
            <h2 class="stats-number text-danger mb-1">{{ $totalPlans }}</h2>
            <p class="stats-label text-muted mb-0">Active Plans</p>
          </div>
        </div>
      </a>
    </div>

    {{-- Upcoming Sessions --}}
    <div class="col-md-3">
      <a href="{{ route('admin.sessions') }}" class="text-decoration-none text-dark">
        <div class="stats-card card shadow-sm border-0">
          <div class="card-body text-center p-4">
            <div class="stats-icon mb-3">
              <div class="icon-wrapper bg-success">
                <i class="fas fa-calendar-alt"></i>
              </div>
            </div>
            <h2 class="stats-number text-success mb-1">{{ $upcomingSessions }}</h2>
            <p class="stats-label text-muted mb-0">Upcoming Sessions</p>
          </div>
        </div>
      </a>
    </div>

  </div>
</div>

<style>
.dashboard-container {
  padding: 0 15px;
}

.stats-card {
  border-radius: 12px;
  transition: all 0.3s ease;
  overflow: hidden;
  position: relative;
}

.stats-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
}

.stats-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 4px;
  background: linear-gradient(90deg, var(--card-color), transparent);
  opacity: 0;
  transition: opacity 0.3s ease;
}

.stats-card:hover::before {
  opacity: 1;
}

.stats-card.border-primary::before {
  --card-color: #007bff;
}

.stats-card.border-warning::before {
  --card-color: #ffc107;
}

.stats-card.border-danger::before {
  --card-color: #dc3545;
}

.stats-card.border-success::before {
  --card-color: #28a745;
}

.stats-icon .icon-wrapper {
  width: 70px;
  height: 70px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto;
  color: white;
  font-size: 1.8rem;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}

.stats-number {
  font-size: 2.5rem;
  font-weight: 700;
  margin-bottom: 0.5rem;
}

.stats-label {
  font-size: 1rem;
  font-weight: 500;
}

/* Color variants for icon backgrounds */
.bg-primary {
  background: linear-gradient(135deg, #007bff, #0056b3);
}

.bg-warning {
  background: linear-gradient(135deg, #ffc107, #e0a800);
}

.bg-danger {
  background: linear-gradient(135deg, #dc3545, #c82333);
}

.bg-success {
  background: linear-gradient(135deg, #28a745, #1e7e34);
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .stats-number {
    font-size: 2rem;
  }
  
  .stats-icon .icon-wrapper {
    width: 60px;
    height: 60px;
    font-size: 1.5rem;
  }
  
  .card-body {
    padding: 1.5rem !important;
  }
}
</style>

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

@endsection
