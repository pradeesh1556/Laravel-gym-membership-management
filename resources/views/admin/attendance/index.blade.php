@extends('layouts.app')
@section('title', 'All Session Attendances')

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

    .table td,
    .table th {
        padding: 0.9rem;
        vertical-align: middle;
    }

    .btn-primary {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        border: none;
        border-radius: 6px;
        transition: background 0.3s ease;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #5b0dbf, #1e63d6);
    }

    .alert {
        border-radius: 8px;
    }
</style>

<div class="card-body">
    @if($sessions->isEmpty())
        <div class="alert alert-info text-center">
            No sessions available yet.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered align-middle mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Plan</th>
                        <th>Trainer</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sessions as $i => $session)
                        <tr>
                            <td class="text-center fw-semibold">{{ $i + 1 }}</td>
                            <td class="fw-semibold">{{ $session->plan->name ?? '-' }}</td>
                            <td>{{ $session->trainer->name ?? '-' }}</td>
                            <td class="text-center">
                                {{ \Carbon\Carbon::parse($session->date)->format('d M Y') }}
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.attendance.view', $session->id) }}" 
                                   class="btn btn-sm btn-primary px-3">
                                    View Details
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
