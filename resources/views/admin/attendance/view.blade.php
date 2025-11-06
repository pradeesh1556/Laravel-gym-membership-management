@extends('layouts.app')
@section('title', 'Attendance Details')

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
        overflow: hidden;
    }

    .card-header {
        font-size: 1.1rem;
        font-weight: 600;
        letter-spacing: 0.5px;
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        color: #fff;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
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

    .badge {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.85rem;
    }

    .badge-success {
        background: #4caf50;
        color: #fff;
    }

    .badge-danger {
        background: #f44336;
        color: #fff;
    }

    .badge-secondary {
        background: #9e9e9e;
        color: #fff;
    }

    .alert {
        border-radius: 8px;
    }
</style>

<div class="card shadow-sm mt-4 mb-5">
    <div class="card-header d-flex justify-content-between align-items-center">
        Attendance for: 
        <span class="fw-normal">
            {{ $session->plan->title ?? 'Plan' }} — {{ \Carbon\Carbon::parse($session->date)->format('d M Y') }}
        </span>
        <a href="{{ route('admin.attendance') }}" class="btn btn-light btn-sm">
            ← Back to All Sessions
        </a>
    </div>

    <div class="card-body">
        @if($attendances->isEmpty())
            <div class="alert alert-info text-center">
                No attendance has been marked for this session yet.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Status</th>
                            <th>Marked At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($attendances as $attendance)
                            <tr>
                                <td class="fw-semibold">{{ $attendance->user->name ?? 'Unknown Member' }}</td>
                                <td class="text-center">
                                    @if($attendance->status === 'present')
                                        <span class="badge badge-success">Present</span>
                                    @elseif($attendance->status === 'absent')
                                        <span class="badge badge-danger">Absent</span>
                                    @else
                                        <span class="badge badge-secondary">Not Marked</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    {{ $attendance->updated_at ? $attendance->updated_at->format('d M Y, H:i') : 'N/A' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
