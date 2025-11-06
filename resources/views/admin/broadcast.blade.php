@extends('layouts.app')
@section('title', 'Broadcast Message - PowerHouse Gym')

@section('content')
<div class="container py-5">
    <div class="card shadow-lg border-0" style="border-radius: 15px;">
        <div class="card-header text-white text-center" style="background: linear-gradient(135deg, #6a11cb, #2575fc); border-radius: 15px 15px 0 0;">
            <h3 class="mb-0">Broadcast Message Panel</h3>
        </div>

        <div class="card-body p-4">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('admin.broadcast.send') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="target" class="form-label fw-bold">Send To:</label>
                    <select name="target" id="target" class="form-control" required onchange="toggleUserSelect()">
                        <option value="">-- Select Target --</option>
                        <option value="all_members">All Members</option>
                        <option value="all_trainers">All Trainers</option>
                        <option value="specific">Specific User</option>
                    </select>
                </div>

                <div class="mb-3" id="userSelect" style="display:none;">
                    <label class="form-label fw-bold">Select User:</label>
                    <select name="user_id" class="form-control">
                        <option value="">-- Select --</option>
                        <optgroup label="Members">
                            @foreach($members as $member)
                                <option value="{{ $member->id }}">{{ $member->name }} (Member)</option>
                            @endforeach
                        </optgroup>
                        <optgroup label="Trainers">
                            @foreach($trainers as $trainer)
                                <option value="{{ $trainer->id }}">{{ $trainer->name }} (Trainer)</option>
                            @endforeach
                        </optgroup>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Subject:</label>
                    <input type="text" name="subject" class="form-control" placeholder="Enter message subject" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Message:</label>
                    <textarea name="message" rows="5" class="form-control" placeholder="Type your message here..." required></textarea>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn text-white px-4 py-2" style="background: linear-gradient(135deg, #6a11cb, #2575fc); border-radius: 8px; font-weight: 600;">
                        Send Message
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleUserSelect() {
    const target = document.getElementById('target').value;
    document.getElementById('userSelect').style.display = target === 'specific' ? 'block' : 'none';
}
</script>
@endsection
