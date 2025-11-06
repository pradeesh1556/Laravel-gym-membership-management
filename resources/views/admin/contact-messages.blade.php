@extends('layouts.app')
@section('title', 'Contact Messages - Admin')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #f3e5f5, #e8eaf6, #ffffff);
        font-family: 'Poppins', sans-serif;
    }

    .card {
        border: none;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    }

    .card-header {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        color: #fff;
        font-weight: 600;
        font-size: 1.1rem;
        letter-spacing: 0.4px;
        padding: 15px 20px;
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
        background-color: #f3e8ff;
        transition: 0.3s ease;
    }

    .table td, .table th {
        vertical-align: middle;
        padding: 0.85rem;
    }

    .message-preview {
        color: #424242;
    }

    .empty-state {
        text-align: center;
        padding: 25px;
        font-style: italic;
        color: #666;
        background: #fafafa;
        border-radius: 8px;
    }

    .pagination {
        justify-content: center;
        margin-top: 1rem;
    }

    .page-link {
        color: #2575fc;
    }

    .page-item.active .page-link {
        background-color: #6a11cb;
        border-color: #6a11cb;
    }
</style>

<div class="card mt-4 mb-5">
    <div class="card-header d-flex justify-content-between align-items-center">
        User Messages
        <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-sm">← Back to Dashboard</a>
    </div>

    <div class="card-body">
        @if($messages->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($messages as $msg)
                            <tr>
                                <td>{{ $msg->id }}</td>
                                <td>{{ $msg->name }}</td>
                                <td>{{ $msg->email }}</td>
                                <td>{{ $msg->phone ?? '-' }}</td>
                                <td>{{ $msg->subject ?? '-' }}</td>
                                <td class="message-preview">{{ Str::limit($msg->message, 80) }}</td>
                                <td>{{ $msg->created_at->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $messages->links() }}
            </div>
        @else
            <div class="empty-state">
                No messages have been received yet.
            </div>
        @endif
    </div>
</div>
@endsection
