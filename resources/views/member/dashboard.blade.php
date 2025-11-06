@extends('layouts.app')
@section('title', 'Member Dashboard - PowerHouse Gym')

@section('content')
@include('partials.welcome-banner')

<div class="dashboard-container">
    {{-- ===== Member Dashboard Cards ===== --}}
    <div class="dashboard-cards">
        <div class="row g-4">
            {{-- Join a Plan Card --}}
            <div class="col-md-3">
                <div class="feature-card card-primary">
                    <div class="card-icon">
                        <i class="fas fa-dumbbell"></i>
                    </div>
                    <h5>Join a Plan</h5>
                    <a href="{{ route('member.plans') }}" class="card-btn">View Plans</a>
                </div>
            </div>

            {{-- My Memberships Card --}}
            <div class="col-md-3">
                <div class="feature-card card-success">
                    <div class="card-icon">
                        <i class="fas fa-running"></i>
                    </div>
                    <h5>My Memberships</h5>
                    <a href="#memberships" class="card-btn">View</a>
                </div>
            </div>

            {{-- Edit Profile Card --}}
            <div class="col-md-3">
                <div class="feature-card card-warning">
                    <div class="card-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <h5>My Profile</h5>
                    <a href="{{ route('member.profile') }}" class="card-btn">Edit Profile</a>
                </div>
            </div>

            {{-- ✅ My Attendance Card --}}
            <div class="col-md-3">
                <div class="feature-card card-info">
                    <div class="card-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h5>My Attendance</h5>
                    <a href="{{ route('member.attendance') }}" class="card-btn">View</a>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== Profile Summary ===== --}}
    <div class="profile-section">
        <h4 class="section-title">Profile Summary</h4>
        <div class="summary-card">
            <div class="row">
                <div class="col-md-6">
                    <div class="info-item">
                        <span class="info-label">Name:</span>
                        <span class="info-value">{{ auth()->user()->name }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Email:</span>
                        <span class="info-value">{{ auth()->user()->email }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Gender:</span>
                        <span class="info-value">{{ auth()->user()->gender ?? 'Not specified' }}</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-item">
                        <span class="info-label">Date of Birth:</span>
                        <span class="info-value">{{ auth()->user()->date_of_birth ?? 'Not specified' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Address:</span>
                        <span class="info-value">{{ auth()->user()->address ?? 'Not specified' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== Active Memberships Table ===== --}}
    @if($memberships->count())
    <div class="memberships-section" id="memberships">
        <h4 class="section-title">My Active Memberships</h4>
        <div class="table-container">
            <table class="memberships-table">
                <thead>
                    <tr>
                        <th>Plan</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Sessions Left</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($memberships as $membership)
                        @php
                            $today = \Carbon\Carbon::now();
                            $start = \Carbon\Carbon::parse($membership->start_date);
                            $end = \Carbon\Carbon::parse($membership->end_date);
                            $totalDays = $start->diffInDays($end) + 1;
                            $usedDays = max($start->diffInDays($today, false), 0);
                            $totalSessions = $membership->plan->sessions ?? $totalDays;
                            // ✅ Ensure no decimal in session count
                            $sessionsLeft = max(floor($totalSessions - $usedDays), 0);
                            $color = $sessionsLeft <= 3 ? 'text-danger' : ($sessionsLeft <= 7 ? 'text-warning' : 'text-success');
                        @endphp
                        <tr>
                            <td>{{ $membership->plan->name }}</td>
                            <td>{{ $start->format('d M Y') }}</td>
                            <td>{{ $end->format('d M Y') }}</td>
                            <td><span class="sessions-badge {{ $color }}">{{ $sessionsLeft }}</span></td>
                            <td>
                                @if($today->between($start, $end))
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Expired</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="no-memberships">
        <i class="fas fa-clipboard-list"></i>
        <p>You have no active memberships yet.</p>
        <a href="{{ route('member.plans') }}" class="btn-primary">Browse Plans</a>
    </div>
    @endif
</div>

{{-- Auto-refresh every 60 seconds --}}
<script>
setInterval(() => {
    fetch("{{ route('member.dashboard') }}", {
        headers: { "X-Requested-With": "XMLHttpRequest" }
    })
    .then(res => res.text())
    .then(html => {
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        const newSection = doc.querySelector('.memberships-section');
        if (newSection) {
            document.querySelector('.memberships-section').innerHTML = newSection.innerHTML;
        }
    });
}, 60000);
</script>

{{-- ===== STYLES (unchanged, plus card-info added) ===== --}}
<style>
.dashboard-container {
    padding: 30px 20px;
    background: linear-gradient(135deg, #0f1a2e 0%, #1a2a40 50%, #0f1a2e 100%);
    min-height: 100vh;
}
.dashboard-cards { margin-bottom: 40px; }
.feature-card {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 15px;
    padding: 30px 25px;
    text-align: center;
    transition: all 0.3s ease;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    height: 100%;
}
.feature-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.15); }
.card-primary { border-top: 4px solid #007bff; }
.card-success { border-top: 4px solid #28a745; }
.card-warning { border-top: 4px solid #ffc107; }
/* ✅ New Attendance Card Color */
.card-info { border-top: 4px solid #17a2b8; }
.card-icon {
    width: 70px; height: 70px; margin: 0 auto 20px;
    border-radius: 50%; display: flex; align-items: center; justify-content: center;
    font-size: 1.8rem; color: white;
}
.card-primary .card-icon { background: linear-gradient(135deg,#007bff,#0056b3); }
.card-success .card-icon { background: linear-gradient(135deg,#28a745,#1e7e34); }
.card-warning .card-icon { background: linear-gradient(135deg,#ffc107,#e0a800); }
/* ✅ New Attendance Card Gradient */
.card-info .card-icon { background: linear-gradient(135deg,#17a2b8,#117a8b); }
.feature-card h5 { font-weight: 700; margin-bottom: 15px; color: #2c3e50; }
.card-btn {
    border: 2px solid; padding: 8px 25px; border-radius: 8px;
    font-weight: 600; text-decoration: none; transition: all 0.3s ease;
}
.card-primary .card-btn { border-color:#007bff; color:#007bff; }
.card-success .card-btn { border-color:#28a745; color:#28a745; }
.card-warning .card-btn { border-color:#ffc107; color:#ffc107; }
.card-info .card-btn { border-color:#17a2b8; color:#17a2b8; }
.card-btn:hover { color:white; transform:translateY(-2px); }
.card-primary .card-btn:hover { background:#007bff; }
.card-success .card-btn:hover { background:#28a745; }
.card-warning .card-btn:hover { background:#ffc107; }
.card-info .card-btn:hover { background:#17a2b8; }
.section-title { color:#fff; font-weight:700; margin-bottom:20px; font-size:1.5rem; }
.profile-section, .memberships-section { margin-bottom:40px; }
.summary-card {
    background:rgba(255,255,255,0.95);
    border-radius:15px; padding:30px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}
.info-item { display:flex; margin-bottom:15px; padding-bottom:15px; border-bottom:1px solid #f0f0f0; }
.info-label { font-weight:600; color:#2c3e50; min-width:120px; }
.info-value { color:#6c757d; flex:1; }
.table-container {
    background:rgba(255,255,255,0.95);
    border-radius:15px; overflow:hidden;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}
.memberships-table { width:100%; border-collapse:collapse; }
.memberships-table thead { background:linear-gradient(135deg,#007bff,#0056b3); }
.memberships-table th {
    color:white; padding:15px 20px; text-align:left; font-weight:600;
}
.memberships-table td {
    padding:15px 20px; border-bottom:1px solid #f0f0f0; color:#495057;
}
.memberships-table tbody tr:hover { background-color:#f8f9fa; }
.sessions-badge {
    background:#28a745; color:white; padding:5px 12px;
    border-radius:20px; font-weight:600; font-size:0.9rem;
}
.no-memberships {
    text-align:center; background:rgba(255,255,255,0.95);
    border-radius:15px; padding:50px 30px; margin:40px 0;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}
.no-memberships i { font-size:3rem; color:#6c757d; margin-bottom:20px; }
.no-memberships p { color:#6c757d; font-size:1.1rem; margin-bottom:25px; }
.btn-primary {
    background:linear-gradient(135deg,#007bff,#0056b3);
    color:white; border:none; padding:12px 30px;
    border-radius:8px; font-weight:600; text-decoration:none;
    transition:all 0.3s ease; display:inline-block;
}
.btn-primary:hover {
    transform:translateY(-2px);
    box-shadow:0 5px 15px rgba(0,123,255,0.4);
    color:white;
}
@media (max-width:768px){
    .dashboard-container{padding:20px 15px;}
    .feature-card{padding:25px 20px; margin-bottom:20px;}
    .summary-card{padding:20px;}
    .info-item{flex-direction:column;}
    .info-label{min-width:auto; margin-bottom:5px;}
    .memberships-table{font-size:0.9rem;}
    .memberships-table th, .memberships-table td{padding:10px 15px;}
}
</style>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
@endsection
