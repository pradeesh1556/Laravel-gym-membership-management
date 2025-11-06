@extends('layouts.app')
@section('title', 'Workout & Diet Plans')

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
        background: #fff;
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

    .btn-success {
        background: linear-gradient(135deg, #00b09b, #96c93d);
        border: none;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-success:hover {
        background: linear-gradient(135deg, #009879, #7abf25);
        transform: translateY(-1px);
    }

    .table {
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
    }

    .table thead th {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        color: #fff;
        text-align: center;
        vertical-align: middle;
    }

    .table tbody td {
        vertical-align: middle;
        text-align: center;
    }

    .table tbody tr:hover {
        background-color: #f3f0ff;
    }

    .badge.bg-info {
        background: linear-gradient(135deg, #42e695, #3bb2b8);
        color: #fff !important;
        border-radius: 6px;
        font-size: 0.9rem;
        padding: 6px 10px;
    }

    .alert-success {
        background-color: #e8f5e9;
        border-left: 4px solid #4caf50;
        color: #256029;
        border-radius: 8px;
        font-weight: 500;
    }

    h3 {
        color: #001233;
    }
</style>

<div class="container mt-4 mb-5">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Workout & Diet Plans</span>
            <a href="{{ route('trainer.trainer_plans.create') }}" class="btn btn-success">+ Create Plan</a>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success mb-3">{{ session('success') }}</div>
            @endif

            @if($plans->isEmpty())
                <div class="alert alert-info text-center">No plans created yet.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Type</th>
                                <th>Member</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Created At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($plans as $plan)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><span class="badge bg-info">{{ ucfirst($plan->plan_type) }}</span></td>
                                    <td class="fw-semibold">{{ $plan->member->name }}</td>
                                    <td>{{ $plan->title }}</td>
                                    <td>{{ $plan->description }}</td>
                                    <td>{{ $plan->created_at->format('d M Y') }}</td>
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
