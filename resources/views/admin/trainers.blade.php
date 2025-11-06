@extends('layouts.app')
@section('title', 'All Trainers - PowerHouse Gym')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #e3f2fd, #f8f9fa, #ffffff);
        font-family: 'Poppins', sans-serif;
    }

    .card {
        border: none;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        background: #fff;
    }

    .card-header {
        background: linear-gradient(135deg, #1565c0, #2196f3);
        color: #fff;
        font-weight: 600;
        letter-spacing: 0.5px;
        font-size: 1.1rem;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .card-header .btn-light {
        background: rgba(255,255,255,0.15);
        border: none;
        color: #fff;
        font-weight: 500;
        border-radius: 8px;
        transition: 0.3s;
    }

    .card-header .btn-light:hover {
        background: rgba(255,255,255,0.3);
    }

    .table thead th {
        background: linear-gradient(135deg, #1565c0, #2196f3);
        color: #fff;
        text-align: center;
        vertical-align: middle;
        font-weight: 600;
        letter-spacing: 0.3px;
        text-transform: uppercase;
    }

    .table td, .table th {
        vertical-align: middle;
        text-align: center;
        padding: 0.9rem;
    }

    .table tbody tr:hover {
        background-color: #e3f2fd;
        transition: background-color 0.3s ease;
    }

    .trainer-name {
        font-weight: 600;
        color: #0d47a1;
    }

    .btn-primary {
        background: linear-gradient(135deg, #1565c0, #2196f3);
        border: none;
        border-radius: 8px;
        padding: 6px 14px;
        font-weight: 500;
        transition: 0.3s;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #0d47a1, #1976d2);
        transform: translateY(-2px);
    }

    .btn-danger, .btn-success, .btn-warning {
        border-radius: 8px;
        padding: 6px 14px;
        font-weight: 500;
        transition: 0.3s;
    }

    .alert {
        border-radius: 10px;
        font-weight: 500;
    }

    .empty-state {
        text-align: center;
        padding: 20px;
        font-style: italic;
        color: #666;
    }

    .badge-active {
        background: #28a745;
        color: white;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 0.75rem;
    }

    .badge-inactive {
        background: #dc3545;
        color: white;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 0.75rem;
    }

    #trainerSearch {
        width: 250px;
        border-radius: 8px;
        padding: 6px 10px;
        border: 1px solid #ccc;
        transition: 0.3s;
    }

    #trainerSearch:focus {
        border-color: #2196f3;
        box-shadow: 0 0 4px rgba(33,150,243,0.4);
        outline: none;
    }
</style>

<div class="card mt-4 mb-5">
    <div class="card-header">
        <span>All Trainers</span>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-sm">← Back to Dashboard</a>
    </div>

    <div class="card-body">
        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if($trainers->isEmpty())
            <div class="empty-state">No trainers found.</div>
        @else
            {{-- 🔍 Search Bar --}}
            <div class="mb-3 text-end">
                <input type="text" id="trainerSearch" class="form-control d-inline-block"
                    placeholder="Search by name or email..." onkeyup="filterTrainers()">
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0" id="trainersTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Specialization</th>
                            <th>Joined</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($trainers as $trainer)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="trainer-name">{{ $trainer->name }}</td>
                            <td>{{ $trainer->email }}</td>
                            <td>{{ $trainer->trainerProfile->phone ?? '-' }}</td>
                            <td>{{ $trainer->trainerProfile->specialization ?? '-' }}</td>
                            <td>{{ $trainer->created_at->format('d M Y') }}</td>
                            <td>
                                @if($trainer->is_active)
                                    <span class="badge-active">Active</span>
                                @else
                                    <span class="badge-inactive">Inactive</span>
                                @endif
                            </td>
                            <td>
                                {{-- ✅ Toggle Button (no icons) --}}
                                <form action="{{ route('admin.trainers.toggleStatus', $trainer->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    @if($trainer->is_active)
                                        <button type="submit" class="btn btn-warning btn-sm"
                                            onclick="return confirm('Deactivate this trainer?');">
                                            Deactivate
                                        </button>
                                    @else
                                        <button type="submit" class="btn btn-success btn-sm"
                                            onclick="return confirm('Activate this trainer?');">
                                            Activate
                                        </button>
                                    @endif
                                </form>

                                {{-- 🗑️ Delete Button (no icon) --}}
                                <form action="{{ route('admin.trainers.delete', $trainer->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure you want to delete this trainer permanently?');">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<script>
function filterTrainers() {
    const input = document.getElementById("trainerSearch");
    const filter = input.value.toLowerCase();
    const rows = document.querySelectorAll("#trainersTable tbody tr");

    rows.forEach(row => {
        const name = row.cells[1].textContent.toLowerCase();
        const email = row.cells[2].textContent.toLowerCase();
        row.style.display = (name.includes(filter) || email.includes(filter)) ? "" : "none";
    });
}
</script>
@endsection
