@extends('layouts.app')
@section('title', 'Trainer Dashboard - PowerHouse Gym')

@section('content')
@include('partials.welcome-banner')

<div class="dashboard-container mt-4">
  <div class="row g-4">
    <div class="col-md-4">
      <div class="stats-card card shadow-sm border-0">
        <div class="card-body text-center p-4">
          <div class="stats-icon mb-3">
            <div class="icon-wrapper bg-primary">
              <i class="fas fa-calendar-check"></i>
            </div>
          </div>
          <h2 class="stats-number text-primary mb-1">{{ $totalSessions }}</h2>
          <p class="stats-label text-muted mb-3">Total Sessions</p>
          <a href="{{ route('trainer.sessions') }}" class="btn btn-outline-primary btn-sm mt-2 action-btn">View Sessions</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="stats-card card shadow-sm border-0">
        <div class="card-body text-center p-4">
          <div class="stats-icon mb-3">
            <div class="icon-wrapper bg-success">
              <i class="fas fa-clock"></i>
            </div>
          </div>
          <h2 class="stats-number text-success mb-1">{{ $todaySessions }}</h2>
          <p class="stats-label text-muted mb-3">Today's Sessions</p>
          <a href="{{ route('trainer.sessions') }}" class="btn btn-outline-success btn-sm mt-2 action-btn">Mark Attendance</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="stats-card card shadow-sm border-0">
        <div class="card-body text-center p-4">
          <div class="stats-icon mb-3">
            <div class="icon-wrapper bg-warning">
              <i class="fas fa-clipboard-list"></i>
            </div>
          </div>
          <h2 class="stats-number text-warning mb-1">{{ $attendanceCount }}</h2>
          <p class="stats-label text-muted mb-3">Attendance Records</p>
          <a href="{{ route('trainer.performance') }}" class="btn btn-outline-warning btn-sm mt-2 action-btn">View Reports</a>
        </div>
      </div>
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

.stats-card .icon-wrapper.bg-primary ~ .stats-number {
  color: #007bff !important;
}

.stats-card .icon-wrapper.bg-success ~ .stats-number {
  color: #28a745 !important;
}

.stats-card .icon-wrapper.bg-warning ~ .stats-number {
  color: #ffc107 !important;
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

.action-btn {
  border-radius: 8px;
  padding: 8px 20px;
  font-weight: 600;
  transition: all 0.3s ease;
  border-width: 2px;
}

.action-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
}

/* Color variants for icon backgrounds */
.bg-primary {
  background: linear-gradient(135deg, #007bff, #0056b3);
}

.bg-success {
  background: linear-gradient(135deg, #28a745, #1e7e34);
}

.bg-warning {
  background: linear-gradient(135deg, #ffc107, #e0a800);
}

/* Button hover effects */
.btn-outline-primary:hover {
  background-color: #007bff;
  border-color: #007bff;
}

.btn-outline-success:hover {
  background-color: #28a745;
  border-color: #28a745;
}

.btn-outline-warning:hover {
  background-color: #ffc107;
  border-color: #ffc107;
  color: #212529;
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
  
  .action-btn {
    padding: 6px 16px;
    font-size: 0.85rem;
  }
}

@media (max-width: 576px) {
  .dashboard-container {
    padding: 0 10px;
  }
}
</style>

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

@endsection