@extends('layouts.app')

@section('title', 'My Attendance')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #f3e5f5, #ede7f6, #ffffff);
        font-family: 'Poppins', sans-serif;
    }

    .attendance-card {
        border-radius: 12px;
        border: none;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        background: white;
        padding: 20px;
    }

    .table thead {
        background-color: #7b1fa2;
        color: white;
    }

    .status-present {
        color: green;
        font-weight: 600;
    }

    .status-absent {
        color: red;
        font-weight: 600;
    }

    /* ✅ Filter Bar Styling */
    .filter-bar {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 15px 20px;
        margin-bottom: 20px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        justify-content: space-between;
    }

    .filter-bar label {
        font-weight: 600;
        color: #4a148c;
        margin-right: 8px;
    }

    .filter-bar input, .filter-bar select {
        padding: 6px 10px;
        border-radius: 6px;
        border: 1px solid #ccc;
    }

    .filter-bar button {
        background: linear-gradient(135deg, #7b1fa2, #4a148c);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 8px 16px;
        font-weight: 600;
        transition: 0.3s;
    }

    .filter-bar button:hover {
        opacity: 0.9;
    }

    @media (max-width: 768px) {
        .filter-bar {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<div class="container py-4">
    <div class="attendance-card">
        <h3 class="mb-4 text-center text-dark">My Attendance History</h3>

        {{-- ✅ Filter Bar --}}
        <div class="filter-bar">
            <div>
                <label for="fromDate">From:</label>
                <input type="date" id="fromDate">
            </div>
            <div>
                <label for="toDate">To:</label>
                <input type="date" id="toDate">
            </div>
            <div>
                <label for="statusFilter">Status:</label>
                <select id="statusFilter">
                    <option value="">All</option>
                    <option value="present">Present</option>
                    <option value="absent">Absent</option>
                </select>
            </div>
            <button id="applyFilter"><i class="fas fa-search"></i> Filter</button>
            <button id="resetFilter" style="background:#9e9e9e"><i class="fas fa-redo"></i> Reset</button>
        </div>

        @if($attendances->isEmpty())
            <div class="text-center text-muted">
                <p>No attendance records found.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-bordered align-middle" id="attendanceTable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Session</th>
                            <th>Trainer</th>
                            <th>Plan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($attendances as $attendance)
                            <tr>
                                <td>{{ $attendance->session->date ?? 'N/A' }}</td>
                                <td>{{ $attendance->session->title ?? 'Gym Session' }}</td>
                                <td>{{ $attendance->session->trainer->name ?? 'N/A' }}</td>
                                <td>{{ $attendance->session->plan->name ?? 'N/A' }}</td>
                                <td>
                                    @if($attendance->status == 'present')
                                        <span class="status-present">Present</span>
                                    @else
                                        <span class="status-absent">Absent</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

{{-- ✅ JS Filtering (Client-side, No Logic Change) --}}
<script>
document.getElementById('applyFilter').addEventListener('click', function() {
    const from = document.getElementById('fromDate').value;
    const to = document.getElementById('toDate').value;
    const status = document.getElementById('statusFilter').value.toLowerCase();
    const rows = document.querySelectorAll('#attendanceTable tbody tr');

    rows.forEach(row => {
        const dateText = row.children[0].innerText.trim();
        const statusText = row.children[4].innerText.trim().toLowerCase();
        const rowDate = dateText !== 'N/A' ? new Date(dateText) : null;

        let show = true;

        // Date filter
        if (from && rowDate && rowDate < new Date(from)) show = false;
        if (to && rowDate && rowDate > new Date(to)) show = false;

        // Status filter
        if (status && status !== statusText) show = false;

        row.style.display = show ? '' : 'none';
    });
});

document.getElementById('resetFilter').addEventListener('click', function() {
    document.getElementById('fromDate').value = '';
    document.getElementById('toDate').value = '';
    document.getElementById('statusFilter').value = '';
    document.querySelectorAll('#attendanceTable tbody tr').forEach(row => {
        row.style.display = '';
    });
});
</script>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
@endsection
