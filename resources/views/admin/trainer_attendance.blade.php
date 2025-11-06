@extends('layouts.app')

@section('title', 'Trainer Attendance')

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

    .fw-bold.text-primary {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: 700;
    }

    .table thead th {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        color: #fff;
        text-align: center;
        vertical-align: middle;
        border: none;
    }

    .table tbody tr:hover {
        background-color: #f5f3ff;
        transition: background-color 0.3s ease;
    }

    .table td, .table th {
        padding: 0.9rem;
        vertical-align: middle;
    }

    .badge {
        font-size: 0.9rem;
        padding: 0.5em 1em;
        border-radius: 30px;
        letter-spacing: 0.3px;
    }

    .btn-outline-secondary {
        border-radius: 30px;
        padding: 0.6em 1.4em;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-outline-secondary:hover {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        color: #fff;
        border-color: transparent;
    }

    /* 🔍 Search Bar Styling */
    .filter-bar {
        background: #f8f9ff;
        border-radius: 12px;
        padding: 1rem 1.5rem;
        margin-bottom: 1rem;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 1rem;
        justify-content: center;
    }

    .filter-bar input {
        border-radius: 30px;
        border: 1px solid #ccc;
        padding: 0.5em 1em;
        font-size: 0.95rem;
    }

    .filter-bar button {
        border-radius: 30px;
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        color: white;
        border: none;
        padding: 0.5em 1.2em;
        cursor: pointer;
        transition: 0.3s ease;
    }

    .filter-bar button:hover {
        opacity: 0.9;
    }
</style>

<div class="container py-5">
    <div class="card shadow-lg border-0 rounded-4 p-4">
        <h3 class="fw-bold text-primary mb-4 text-center">Trainer Attendance Overview</h3>

        <!-- 🔍 Search Filter Bar -->
        <div class="filter-bar">
            <input type="text" id="searchName" placeholder="Search by trainer name...">
            <input type="date" id="searchDate">
            <button id="applyFilter">Search</button>
            <button id="resetFilter" style="background:#adb5bd;">Reset</button>
        </div>

        <table class="table table-bordered mt-3 align-middle" id="attendanceTable">
            <thead class="text-center">
                <tr>
                    <th>Trainer Name</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $attendance)
                    <tr class="text-center">
                        <td>{{ $attendance->trainer->name ?? 'N/A' }}</td>
                        <td>{{ \Carbon\Carbon::parse($attendance->date)->format('Y-m-d') }}</td> <!-- ISO format for easy filtering -->
                        <td>
                            <span class="badge bg-{{ $attendance->status == 'present' ? 'success' : 'danger' }}">
                                {{ ucfirst($attendance->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">No attendance records yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="text-end mt-3">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4">
                Back to Dashboard
            </a>
        </div>
    </div>
</div>

<!-- 🔧 Filtering Script -->
<script>
document.getElementById('applyFilter').addEventListener('click', function() {
    const nameInput = document.getElementById('searchName').value.toLowerCase();
    const dateInput = document.getElementById('searchDate').value;
    const rows = document.querySelectorAll('#attendanceTable tbody tr');

    rows.forEach(row => {
        const nameText = row.children[0].innerText.toLowerCase();
        const dateText = row.children[1].innerText.trim();

        let show = true;

        // Filter by trainer name
        if (nameInput && !nameText.includes(nameInput)) {
            show = false;
        }

        // Filter by date
        if (dateInput && dateText !== dateInput) {
            show = false;
        }

        row.style.display = show ? '' : 'none';
    });
});

document.getElementById('resetFilter').addEventListener('click', function() {
    document.getElementById('searchName').value = '';
    document.getElementById('searchDate').value = '';
    document.querySelectorAll('#attendanceTable tbody tr').forEach(row => row.style.display = '');
});
</script>
@endsection
