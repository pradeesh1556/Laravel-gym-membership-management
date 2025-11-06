@extends('layouts.app')
@section('title', 'Session Attendance')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #f3e5f5, #e8eaf6, #ffffff);
        font-family: 'Poppins', sans-serif;
    }

    .card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        background: #fff;
        padding: 25px;
        max-width: 950px;
        margin: 50px auto;
    }

    .card-header {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        color: white;
        font-weight: 600;
        border-radius: 10px;
        padding: 12px 18px;
        font-size: 1.1rem;
    }

    .form-control {
        border-radius: 8px;
        border: 1px solid #ccc;
        transition: all 0.3s ease;
        padding: 6px 10px;
    }

    .form-control:focus {
        border-color: #6a11cb;
        box-shadow: 0 0 6px rgba(106, 17, 203, 0.3);
    }

    table {
        margin-top: 15px;
        border-radius: 10px;
        overflow: hidden;
    }

    thead th {
        background: #001233;
        color: #fff;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    tbody tr:hover {
        background: #f7f9fc;
        transition: 0.2s ease;
    }

    .btn-primary {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
        font-weight: 600;
        transition: all 0.3s ease;
        display: block;
        margin: 20px auto 0;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #5b0eb7, #1b63e0);
        transform: translateY(-1px);
    }

    small.text-muted {
        color: #6c757d !important;
    }
</style>

<div class="card">
    <div class="card-header">
        Attendance for: {{ $session->plan->name ?? 'Plan' }} — {{ \Carbon\Carbon::parse($session->date)->format('d M Y') }}
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('trainer.session.attendance.mark', $session->id) }}">
            @csrf

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Status</th>
                            <th>Last Marked</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($members as $member)
                            @php $att = $existing->get($member->id); @endphp
                            <tr>
                                <td>
                                    <strong>{{ $member->name }}</strong><br>
                                    <small class="text-muted">{{ $member->email }}</small>
                                </td>
                                <td>
                                    <select name="attendances[{{ $member->id }}]" class="form-control" required>
                                        <option value="present" {{ optional($att)->status === 'present' ? 'selected' : '' }}>Present</option>
                                        <option value="absent" {{ optional($att)->status === 'absent' ? 'selected' : '' }}>Absent</option>
                                        <option value="late" {{ optional($att)->status === 'late' ? 'selected' : '' }}>Late</option>
                                    </select>
                                </td>
                                <td>
                                    @if($att)
                                        <small class="text-muted">Marked: {{ ucfirst($att->status) }} at {{ $att->updated_at->format('H:i') }}</small>
                                    @else
                                        <small class="text-muted">Not marked</small>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <button type="submit" class="btn btn-primary">Save Attendance</button>
        </form>
    </div>
</div>
@endsection
