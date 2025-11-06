@extends('layouts.app')
@section('title', 'Manage Plans - PowerHouse Gym')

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
        letter-spacing: 0.5px;
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        color: #fff;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
    }

    .form-control, .btn {
        border-radius: 8px;
    }

    .table thead th {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        color: #fff;
        text-align: center;
        vertical-align: middle;
    }

    .table tbody tr:hover {
        background: #f5f3ff;
    }

    .table td, .table th {
        padding: 0.9rem;
        vertical-align: middle;
    }

    .btn-success {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        border: none;
        color: #fff;
    }

    .btn-success:hover {
        background: linear-gradient(135deg, #5b0dbf, #1e63d6);
    }

    .btn-danger {
        border-radius: 6px;
        background-color: #dc3545;
        border: none;
    }

    .btn-danger:hover {
        background-color: #c82333;
    }

    .btn-warning {
        background: linear-gradient(135deg, #f6d365, #fda085);
        color: #333;
        border: none;
    }

    .btn-warning:hover {
        background: linear-gradient(135deg, #f5c46b, #fb8b58);
    }

    .alert {
        border-radius: 8px;
    }

    .fw-semibold {
        color: #333;
    }
</style>

<div class="card shadow-sm mb-5">
    <div class="card-header fw-bold">
        Add New Plan
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.plans.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="title" class="form-label fw-semibold">Plan Title</label>
                    <input type="text" name="title" id="title" class="form-control" 
                           value="{{ old('title') }}" placeholder="e.g., Basic Plan" required>
                </div>

                <div class="col-md-6">
                    <label for="price" class="form-label fw-semibold">Price (₹)</label>
                    <input type="number" name="price" id="price" class="form-control"
                           value="{{ old('price') }}" step="0.01" required>
                </div>

                <div class="col-md-6">
                    <label for="duration_days" class="form-label fw-semibold">Duration (Days)</label>
                    <input type="number" name="duration_days" id="duration_days" class="form-control"
                           value="{{ old('duration_days') ?? 30 }}" required>
                </div>

                <div class="col-md-6">
                    <label for="sessions_allowed" class="form-label fw-semibold">Allowed Sessions</label>
                    <input type="number" name="sessions_allowed" id="sessions_allowed" class="form-control"
                           value="{{ old('sessions_allowed') ?? 10 }}" required>
                </div>

                <div class="col-12">
                    <label for="description" class="form-label fw-semibold">Description</label>
                    <textarea name="description" id="description" rows="3" class="form-control"
                              placeholder="Add a short summary of what this plan includes...">{{ old('description') }}</textarea>
                </div>
            </div>

            <div class="text-end mt-4">
                <button type="submit" class="btn btn-success px-4">
                    <i class="bi bi-plus-circle"></i> Add Plan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Existing Plans Table -->
<div class="card shadow-sm">
    <div class="card-header fw-bold">
        Existing Plans
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered align-middle mb-0">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Price (₹)</th>
                        <th>Duration</th>
                        <th>Sessions</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($plans as $plan)
                    <tr>
                        <td class="fw-bold">{{ $plan->title }}</td>
                        <td style="max-width: 300px;">{{ Str::limit($plan->description, 100) }}</td>
                        <td class="text-center fw-semibold text-success">₹{{ number_format($plan->price, 2) }}</td>
                        <td class="text-center">{{ $plan->duration_days }} days</td>
                        <td class="text-center">{{ $plan->sessions_allowed }}</td>
                        <td class="text-center d-flex justify-content-center gap-2">
                            <!-- Edit Button -->
                            <button class="btn btn-warning btn-sm px-3"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#editPlanModal{{ $plan->id }}">
                                <i class="bi bi-pencil"></i> Edit
                            </button>

                            <!-- Delete Button -->
                            <form action="{{ route('admin.plans.delete', $plan->id) }}" method="POST" 
                                  onsubmit="return confirm('Are you sure you want to delete this plan?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm px-3">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>

                    <!-- Edit Plan Modal -->
                    <div class="modal fade" id="editPlanModal{{ $plan->id }}" tabindex="-1" aria-labelledby="editPlanLabel{{ $plan->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header bg-primary text-white">
                                    <h5 class="modal-title" id="editPlanLabel{{ $plan->id }}">Edit Plan - {{ $plan->title }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('admin.plans.update', $plan->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Plan Title</label>
                                                <input type="text" name="title" value="{{ $plan->title }}" class="form-control" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Price (₹)</label>
                                                <input type="number" name="price" step="0.01" value="{{ $plan->price }}" class="form-control" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Duration (Days)</label>
                                                <input type="number" name="duration_days" value="{{ $plan->duration_days }}" class="form-control" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Allowed Sessions</label>
                                                <input type="number" name="sessions_allowed" value="{{ $plan->sessions_allowed }}" class="form-control" required>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label fw-semibold">Description</label>
                                                <textarea name="description" rows="3" class="form-control">{{ $plan->description }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-success">Save Changes</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No plans available yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
