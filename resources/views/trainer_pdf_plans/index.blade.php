@extends('layouts.app')

@section('title', 'Trainer PDF Plans')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #e3f2fd, #ede7f6, #ffffff);
        font-family: 'Poppins', sans-serif;
    }

    .container {
        max-width: 1100px;
    }

    h2 {
        color: #001233;
        letter-spacing: 0.5px;
    }

    .btn-success {
        background: linear-gradient(135deg, #00b09b, #96c93d);
        border: none;
        border-radius: 10px;
        font-weight: 600;
        transition: 0.3s ease;
    }

    .btn-success:hover {
        transform: translateY(-1px);
        background: linear-gradient(135deg, #00a489, #85b736);
    }

    .table {
        border-radius: 10px;
        overflow: hidden;
        background: #fff;
    }

    thead th {
        background: #001233;
        color: #fff;
        text-transform: uppercase;
        font-size: 0.9rem;
        letter-spacing: 0.4px;
    }

    tbody tr:hover {
        background: #f1f5fb;
        transition: 0.2s ease;
    }

    .btn-outline-primary {
        border-radius: 8px;
        border: 1px solid #4e73df;
        color: #4e73df;
        font-weight: 500;
        transition: 0.3s ease;
    }

    .btn-outline-primary:hover {
        background: #4e73df;
        color: white;
        transform: translateY(-1px);
    }

    .table-responsive {
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 5px 18px rgba(0, 0, 0, 0.08);
    }

    .alert-success {
        background: #d9fdd3;
        color: #1b5e20;
        font-weight: 500;
        border-radius: 8px;
    }
</style>

<div class="container mt-4">
    <h2 class="mb-4 text-center fw-bold">All Workout / Diet Plans</h2>

    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('trainer_pdf_plans.create') }}" class="btn btn-success">
            <i class="fas fa-plus-circle"></i> Create & Send New Plan
        </a>
    </div>

    <div class="table-responsive shadow-sm">
        <table class="table table-bordered table-hover align-middle text-center">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Member</th>
                    <th>Trainer</th>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($plans as $plan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $plan->member->name ?? 'N/A' }}</td>
                        <td>{{ $plan->trainer->name ?? 'N/A' }}</td>
                        <td>{{ $plan->title }}</td>
                        <td>
                            <span class="badge bg-info text-dark px-3 py-2 rounded-pill">
                                {{ ucfirst($plan->plan_type) }}
                            </span>
                        </td>
                        <td>{{ $plan->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ asset('storage/trainer_plans/plan_'.$plan->id.'.pdf') }}"
                               target="_blank" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-file-pdf"></i> View PDF
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">No plans found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
