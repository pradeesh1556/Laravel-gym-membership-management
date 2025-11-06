@extends('layouts.app')
@section('title', 'Edit Session')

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

    .form-control {
        border-radius: 8px;
        padding: 10px;
        border: 1px solid #d0d0d0;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #6a11cb;
        box-shadow: 0 0 6px rgba(106, 17, 203, 0.3);
    }

    label.form-label {
        font-weight: 600;
        color: #333;
    }

    .btn-primary {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        border: none;
        border-radius: 8px;
        padding: 10px 20px;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #5b0dbf, #1e63d6);
    }

    .btn-secondary {
        background-color: #6c757d;
        border: none;
        border-radius: 8px;
        padding: 10px 20px;
    }

    .btn-secondary:hover {
        background-color: #5a6268;
    }

    .alert {
        border-radius: 8px;
    }

    .fw-semibold {
        color: #333;
    }
</style>

<div class="card shadow-sm mt-4 mb-5">
    <div class="card-header fw-bold">
        Edit Session
    </div>

    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.sessions.update', $session->id) }}">
            @csrf
            @method('PUT')

            <div class="row g-3">
                {{-- Select Member --}}
                <div class="col-md-6">
                    <label for="member_id" class="form-label">Select Member</label>
                    <select name="member_id" id="member_id" class="form-control" required>
                        <option value="">-- Select Member --</option>
                        @foreach($members as $member)
                            <option value="{{ $member->id }}" {{ $session->member_id == $member->id ? 'selected' : '' }}>
                                {{ $member->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Select Plan --}}
                <div class="col-md-6">
                    <label for="plan_id" class="form-label">Select Plan</label>
                    <select name="plan_id" id="plan_id" class="form-control" required>
                        <option value="">-- Select Plan --</option>
                        @foreach($plans as $plan)
                            <option value="{{ $plan->id }}" {{ $session->plan_id == $plan->id ? 'selected' : '' }}>
                                {{ $plan->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Select Trainer --}}
                <div class="col-md-6">
                    <label for="trainer_id" class="form-label">Select Trainer</label>
                    <select name="trainer_id" id="trainer_id" class="form-control" required>
                        <option value="">-- Select Trainer --</option>
                        @foreach($trainers as $trainer)
                            <option value="{{ $trainer->id }}" {{ $session->trainer_id == $trainer->id ? 'selected' : '' }}>
                                {{ $trainer->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Date --}}
                <div class="col-md-6">
                    <label for="date" class="form-label">Session Date</label>
                    <input type="date" name="date" id="date" class="form-control" 
                           value="{{ $session->date }}" required>
                </div>

                {{-- Start Time --}}
                <div class="col-md-6">
                    <label for="start_time" class="form-label">Start Time</label>
                    <input type="time" name="start_time" id="start_time" class="form-control" 
                           value="{{ $session->start_time }}" required>
                </div>

                {{-- End Time --}}
                <div class="col-md-6">
                    <label for="end_time" class="form-label">End Time</label>
                    <input type="time" name="end_time" id="end_time" class="form-control" 
                           value="{{ $session->end_time }}" required>
                </div>
            </div>

            <div class="text-end mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Update Session
                </button>
                <a href="{{ route('admin.sessions') }}" class="btn btn-secondary ms-2">
                    <i class="bi bi-x-circle"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
