@extends('layouts.app')
@section('title', 'All Sessions')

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

    .btn-primary {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        border: none;
        color: #fff;
    }

    .btn-primary:hover {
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

    .alert {
        border-radius: 8px;
    }

    .fw-semibold {
        color: #333;
    }

    .alert-info a {
        color: #2575fc;
        font-weight: 600;
        text-decoration: none;
    }

    .alert-info a:hover {
        text-decoration: underline;
    }
</style>

<div class="card shadow-sm mt-4 mb-5">
    <div class="card-header d-flex justify-content-between align-items-center fw-bold">
        <span>All Sessions</span>
        <a href="{{ route('admin.sessions.create') }}" class="btn btn-success btn-sm">+ Assign New Session</a>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif

        @if($sessions->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Member</th>
                            <th>Plan</th>
                            <th>Trainer</th>
                            <th>Date</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sessions as $index => $session)
                            <tr>
                                <td class="text-center fw-semibold">{{ $index + 1 }}</td>
                                <td>{{ $session->member->name ?? '-' }}</td>
                                <td>{{ $session->plan->name ?? '-' }}</td>
                                <td>{{ $session->trainer->name ?? '-' }}</td>
                                <td class="text-center">{{ \Carbon\Carbon::parse($session->date)->format('d M Y') }}</td>
                                <td class="text-center">{{ $session->start_time }}</td>
                                <td class="text-center">{{ $session->end_time }}</td>
                                <td class="text-center">
                                    <a href="{{ route('admin.sessions.edit', $session->id) }}" class="btn btn-primary btn-sm px-3">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.sessions.destroy', $session->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm px-3" onclick="return confirm('Are you sure you want to delete this session?');">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info mt-3">
                No sessions found. <a href="{{ route('admin.sessions.create') }}">Assign a new session</a>.
            </div>
        @endif
    </div>
</div>
@endsection
