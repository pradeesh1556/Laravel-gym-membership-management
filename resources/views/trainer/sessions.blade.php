@extends('layouts.app')
@section('title', 'My Sessions')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #f3e5f5, #e8eaf6, #ffffff);
        font-family: 'Poppins', sans-serif;
    }

    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .card-header {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        color: #fff;
        font-weight: 600;
        font-size: 1.1rem;
        letter-spacing: 0.4px;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
        padding: 15px 20px;
    }

    .table thead th {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        color: #fff;
        text-align: center;
        vertical-align: middle;
    }

    .table tbody tr:hover {
        background-color: #f3f0ff;
    }

    .table td, .table th {
        padding: 0.85rem;
        vertical-align: middle;
        text-align: center;
    }

    .btn-primary {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        border: none;
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #5b0dbf, #1e63d6);
        transform: translateY(-1px);
    }

    .alert-info {
        background-color: #e8f0fe;
        color: #1a73e8;
        border-left: 4px solid #1a73e8;
        border-radius: 8px;
        font-weight: 500;
    }
</style>

<div class="container mt-4 mb-5">
    <div class="card">
        <div class="card-header">
            My Sessions
        </div>
        <div class="card-body">
            @if($sessions->isEmpty())
                <div class="alert alert-info text-center">
                    No sessions assigned yet.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Plan</th>
                                <th>Trainer</th> {{-- ✅ Added Trainer Column --}}
                                <th>Date</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Attendance</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sessions as $i => $session)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td class="fw-semibold">{{ $session->plan->name ?? '-' }}</td>
                                    <td>
                                        {{ $session->trainer->name ?? '-' }}<br>
                                        <small class="text-muted">{{ $session->trainer->email ?? '' }}</small>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($session->date)->format('d M Y') }}</td>
                                    <td>{{ $session->start_time }}</td>
                                    <td>{{ $session->end_time }}</td>
                                    <td>
                                        <a href="{{ route('trainer.session.attendance', $session->id) }}" class="btn btn-sm btn-primary">
                                            Mark / View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
