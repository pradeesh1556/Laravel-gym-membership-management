@extends('layouts.app')
@section('title', 'Performance Report - PowerHouse Gym')

@section('content')
<div class="container mt-4">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-warning text-dark fw-bold text-center py-3" style="font-size: 1.3rem;">
            <i class="fas fa-chart-line me-2"></i> Performance Report
        </div>

        <div class="card-body bg-light">
            <div class="row text-center mb-4">
                <div class="col-md-4">
                    <div class="p-3 bg-white rounded shadow-sm">
                        <h6 class="text-muted mb-1">Total Sessions</h6>
                        <h4 class="fw-bold text-primary">{{ $totalSessions }}</h4>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-white rounded shadow-sm">
                        <h6 class="text-muted mb-1">Total Attendance</h6>
                        <h4 class="fw-bold text-success">{{ $totalAttendance }}</h4>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-white rounded shadow-sm">
                        <h6 class="text-muted mb-1">Average Attendance / Session</h6>
                        <h4 class="fw-bold text-dark">{{ $averageAttendance }}</h4>
                    </div>
                </div>
            </div>

            <div class="table-responsive shadow rounded">
                <table class="table table-bordered align-middle">
                    <thead class="table-warning text-center">
                        <tr>
                            <th>Session ID</th>
                            <th>Date</th>
                            <th>Plan</th>
                            <th>Attendance Count</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sessions as $session)
                            <tr>
                                <td class="text-center fw-semibold">{{ $session->id }}</td>
                                <td>{{ \Carbon\Carbon::parse($session->date)->format('d M Y') }}</td>
                                <td>{{ $session->plan->name ?? 'N/A' }}</td>
                                <td class="text-center fw-bold text-success">{{ $session->attendances_count }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">No session data available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
