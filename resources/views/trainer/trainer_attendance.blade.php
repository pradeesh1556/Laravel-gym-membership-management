@extends('layouts.app')

@section('title', 'My Attendance')

@section('content')
<style>
    /* === Unified Attendance Page Styling === */
    .attendance-card {
        background: linear-gradient(135deg, #EEF2FF 0%, #E0E7FF 100%);
        min-height: 80vh;
        border-radius: 20px;
        padding: 50px 40px;
        box-shadow: 0 10px 35px rgba(79, 70, 229, 0.15);
        transition: all 0.3s ease;
        backdrop-filter: blur(8px);
        animation: fadeInUp 0.6s ease forwards;
    }

    .attendance-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 40px rgba(79, 70, 229, 0.25);
    }

    .attendance-header h3 {
        font-weight: 700;
        color: #4F46E5;
        letter-spacing: 0.5px;
    }

    .mark-btn {
        background: linear-gradient(135deg, #22c55e, #16a34a);
        color: #fff;
        font-weight: 600;
        border: none;
        border-radius: 50px;
        padding: 10px 24px;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(22, 163, 74, 0.3);
    }

    .mark-btn:hover {
        background: linear-gradient(135deg, #16a34a, #15803d);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(22, 163, 74, 0.4);
    }

    /* Table styling */
    .attendance-table {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .attendance-table th {
        background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 100%);
        color: #fff;
        font-weight: 600;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        border: none;
    }

    .attendance-table tbody tr {
        transition: all 0.2s ease;
    }

    .attendance-table tbody tr:hover {
        background-color: #f8fafc;
        transform: scale(1.01);
    }

    .badge {
        padding: 8px 14px;
        font-size: 0.9rem;
        font-weight: 600;
        border-radius: 30px;
        letter-spacing: 0.3px;
        text-transform: capitalize;
    }

    .text-muted {
        color: #94a3b8 !important;
    }

    .back-btn {
        border-radius: 50px;
        padding: 8px 24px;
        font-weight: 600;
        color: #4F46E5;
        border-color: #4F46E5;
        transition: all 0.3s ease;
    }

    .back-btn:hover {
        background-color: #4F46E5;
        color: #fff;
    }

    /* Animation */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="container py-5">
    <div class="attendance-card">
        <div class="attendance-header d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">My Attendance</h3>
            <form method="POST" action="{{ route('trainer.attendance.mark') }}">
                @csrf
                <button type="submit" class="mark-btn">
                    Mark Present Today
                </button>
            </form>
        </div>

        @if(session('success'))
            <div class="alert alert-success mt-2 shadow-sm rounded-pill text-center fw-semibold">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive mt-4">
            <table class="table attendance-table align-middle text-center">
                <thead>
                    <tr>
                        <th width="50%">Date</th>
                        <th width="50%">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $attendance)
                        <tr>
                            <td class="fw-semibold text-dark">
                                {{ \Carbon\Carbon::parse($attendance->date)->format('d M Y') }}
                            </td>
                            <td>
                                <span class="badge bg-{{ $attendance->status == 'present' ? 'success' : 'danger' }}">
                                    {{ ucfirst($attendance->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center text-muted py-4">
                                No attendance records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="text-end mt-4">
            <a href="{{ route('trainer.dashboard') }}" class="btn btn-outline-primary back-btn">
                Back to Dashboard
            </a>
        </div>
    </div>
</div>
@endsection
