@extends('layouts.app')
@section('title', 'Memberships')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #f3e5f5, #ede7f6, #ffffff);
        font-family: 'Poppins', sans-serif;
    }
    .card {
        border-radius: 12px;
        border: none;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }
    .card-header {
        font-size: 1.1rem;
        font-weight: 600;
        letter-spacing: 0.5px;
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        color: #fff;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .table thead th {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        color: #fff;
        text-align: center;
        vertical-align: middle;
    }
    .table tbody tr:hover {
        background-color: #f5f3ff;
        transition: background-color 0.3s ease;
    }
    .table td, .table th {
        padding: 0.9rem;
        vertical-align: middle;
    }
    .fw-semibold { color: #333; }
    .badge { border-radius: 6px; padding: 6px 10px; }
    .btn-danger {
        background: linear-gradient(135deg, #ff4b2b, #ff416c);
        border: none;
        padding: 5px 12px;
        border-radius: 6px;
        font-weight: 500;
        color: #fff;
    }
    .btn-danger:hover {
        background: linear-gradient(135deg, #ff1e56, #ff4b2b);
    }
    .btn-header {
        background: #fff;
        color: #2575fc;
        font-weight: 500;
        border-radius: 6px;
        border: 1px solid #e0e0e0;
    }
    .btn-header:hover {
        background: #2575fc;
        color: #fff;
    }
</style>

<div class="card shadow-sm mt-4 mb-5">
    <div class="card-header">
        <span>Memberships</span>
        <button id="toggleActivitiesBtn" class="btn btn-header btn-sm" type="button">
            View Recent Activities
        </button>
    </div>

    
    <div class="collapse" id="recentActivitiesCollapse">
        @foreach($recentActivities as $activity)
            <div class="alert alert-success m-3">
                {{ $activity->user_name }} - {{ $activity->plan_title }} ({{ $activity->time_ago }})
            </div>
        @endforeach
    </div>

    <div class="card-body p-0">
        @if(session('success'))
            <div class="alert alert-success m-3">{{ session('success') }}</div>
        @endif

        @if($memberships->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Member</th>
                            <th>Plan</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Remaining Days</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($memberships as $m)
                            @php
                                $today = \Carbon\Carbon::now();
                                $start = \Carbon\Carbon::parse($m->start_date);
                                $end = \Carbon\Carbon::parse($m->end_date);
                                $remainingDays = max(round($today->diffInDays($end, false)), 0);
                            @endphp
                            <tr>
                                <td class="text-center fw-semibold">{{ $m->id }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $m->user->name }}</div>
                                    <small class="text-muted">{{ $m->user->email }}</small>
                                </td>
                                <td class="fw-semibold">{{ $m->plan->title }}</td>
                                <td class="text-center">{{ $start->format('d M Y') }}</td>
                                <td class="text-center">{{ $end->format('d M Y') }}</td>
                                <td class="text-center">
                                    @if($remainingDays > 10)
                                        <span class="badge bg-success">{{ $remainingDays }}</span>
                                    @elseif($remainingDays > 0)
                                        <span class="badge bg-warning text-dark">{{ $remainingDays }}</span>
                                    @else
                                        <span class="badge bg-danger">0</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('admin.memberships.delete', $m->id) }}" method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this membership?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info m-3 text-center">
                No memberships found.
            </div>
        @endif
    </div>
</div>

<!-- ✅ Bootstrap JS (if not already included in your layout) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // 👇 Toggle + Reset in one button
    const toggleBtn = document.getElementById('toggleActivitiesBtn');
    const collapseEl = document.getElementById('recentActivitiesCollapse');
    const collapse = new bootstrap.Collapse(collapseEl, { toggle: false });

    toggleBtn.addEventListener('click', () => {
        if (collapseEl.classList.contains('show')) {
            // Hide (acts as reset)
            collapse.hide();
            toggleBtn.textContent = 'View Recent Activities';
        } else {
            // Show
            collapse.show();
            toggleBtn.textContent = 'Hide Recent Activities';
        }
    });
</script>
@endsection
