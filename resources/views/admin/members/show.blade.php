@extends('layouts.app')

@section('title', 'Member Details')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4 p-4">
        <h2 class="fw-bold text-primary mb-4">
            <i class="bi bi-person-circle me-2"></i> Member Details
        </h2>

        <div class="mb-3">
            <strong>Name:</strong> {{ $member->name }}
        </div>

        <div class="mb-3">
            <strong>Email:</strong> {{ $member->email }}
        </div>

        <div class="mb-3">
            <strong>Active Plan:</strong>
            {{ optional(optional($member->memberships->first())->plan)->name ?? 'No Plan' }}
        </div>

        <div class="mb-3">
            <strong>Joined On:</strong> {{ $member->created_at->format('d M Y') }}
        </div>

        <div class="mb-3">
            <strong>Status:</strong>
            @if($member->is_active)
                <span class="badge bg-success">Active</span>
            @else
                <span class="badge bg-danger">Inactive</span>
            @endif
        </div>

        <a href="{{ route('admin.members') }}" class="btn btn-secondary mt-3">
            ← Back to Members
        </a>
    </div>
</div>
@endsection
