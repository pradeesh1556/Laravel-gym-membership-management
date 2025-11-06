@extends('layouts.app')
@section('title', 'Member Details - PowerHouse Gym')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h4>{{ $member->name }}'s Profile</h4>
        </div>
        <div class="card-body">
            <p><strong>Email:</strong> {{ $member->email }}</p>
            <p><strong>Gender:</strong> {{ $member->gender ?? 'N/A' }}</p>
            <p><strong>Date of Birth:</strong> {{ $member->date_of_birth ?? 'N/A' }}</p>
            <p><strong>Address:</strong> {{ $member->address ?? 'N/A' }}</p>

            <h5 class="mt-4 mb-3 text-primary">Active Memberships</h5>
            @if($member->memberships->count())
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Plan</th>
                        <th>Start</th>
                        <th>End</th>
                        <th>Sessions Left</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($member->memberships as $membership)
                    <tr>
                        <td>{{ $membership->plan->name }}</td>
                        <td>{{ \Carbon\Carbon::parse($membership->start_date)->format('d M Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($membership->end_date)->format('d M Y') }}</td>
                        <td>{{ $membership->sessions_remaining }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <p>No active memberships.</p>
            @endif
        </div>
    </div>
</div>
@endsection
