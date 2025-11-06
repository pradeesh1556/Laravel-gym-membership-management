@extends('layouts.app')
@section('title', 'Send Email - Admin')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #f3e5f5, #e8eaf6, #ffffff);
        font-family: 'Poppins', sans-serif;
    }
    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    .card-header {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        color: #fff;
        font-weight: 600;
        font-size: 1.1rem;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
        padding: 15px 20px;
    }
    .form-label { font-weight: 500; color: #333; }
    .form-select, .form-control, .btn { border-radius: 8px; }
    .btn-primary {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        border: none;
        transition: 0.3s;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #2575fc, #6a11cb);
        transform: translateY(-1px);
    }
    .success-message {
        background: #e8f5e9;
        color: #2e7d32;
        border-left: 4px solid #43a047;
        padding: 10px 15px;
        border-radius: 6px;
        margin-bottom: 15px;
        font-weight: 500;
    }
</style>

<div class="container mt-4 mb-5">
    <div class="card">
        <div class="card-header">
            Send Email (Welcome / Offer / Announcement)
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('admin.sendWelcomeMail') }}" method="POST">
                @csrf

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Recipient Type</label>
                        <select name="recipient_type" id="recipient_type" class="form-select">
                            <option value="">-- Choose Type --</option>
                            <option value="member">Members</option>
                            <option value="trainer">Trainers</option>
                            <option value="all">All</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Select Specific User (optional)</label>
                        <select name="user_id" id="user_id" class="form-select">
                            <option value="">-- All or Based on Type --</option>
                            @foreach($members as $member)
                                <option class="user-option member-option" value="{{ $member->id }}">
                                    Member: {{ $member->name }} ({{ $member->email }})
                                </option>
                            @endforeach
                            @foreach($trainers as $trainer)
                                <option class="user-option trainer-option" value="{{ $trainer->id }}">
                                    Trainer: {{ $trainer->name }} ({{ $trainer->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Choose Template</label>
                        <select id="templateSelect" class="form-select">
                            <option value="">-- Select Template --</option>
                            <option value="welcome"> Welcome Message</option>
                            <option value="offer"> Special Offer</option>
                            <option value="holiday"> Holiday Announcement</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Subject</label>
                    <input type="text" id="subject" name="subject" class="form-control" placeholder="Enter subject..." required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Custom Message</label>
                    <textarea id="custom_message" name="custom_message" class="form-control" rows="6" placeholder="Write your message..." required></textarea>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary px-4">
                        Send Email
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const recipientSelect = document.getElementById('recipient_type');
recipientSelect.addEventListener('change', function() {
    const selected = this.value;
    document.querySelectorAll('.member-option, .trainer-option').forEach(opt => opt.style.display = 'none');
    if (selected === 'member') {
        document.querySelectorAll('.member-option').forEach(opt => opt.style.display = 'block');
    } else if (selected === 'trainer') {
        document.querySelectorAll('.trainer-option').forEach(opt => opt.style.display = 'block');
    } else {
        document.querySelectorAll('.member-option, .trainer-option').forEach(opt => opt.style.display = 'block');
    }
});

document.getElementById('templateSelect').addEventListener('change', function() {
    const subject = document.getElementById('subject');
    const message = document.getElementById('custom_message');
    let template = this.value;

    if (template === 'welcome') {
        subject.value = "Welcome to PowerHouse Gym!";
        message.value = `Hi Hello,\n\nWelcome to PowerHouse Gym! \nWe’re thrilled to have you join our fitness family. Get ready to achieve your goals with us!\n\nStay strong,\nPowerHouse Gym Team`;
    } 
    else if (template === 'offer') {
        subject.value = " Exclusive Gym Offer – Limited Time!";
        message.value = `Hello\n\nEnjoy *20% OFF* on your next membership renewal or personal training package.\nOffer valid till this weekend!\n\nTrain smart, stay fit \nPowerHouse Gym`;
    } 
    else if (template === 'holiday') {
        subject.value = "PowerHouse Gym Holiday Notice";
        message.value = `Hello,\n\nPowerHouse Gym will remain closed on *Sunday, November 3rd* for Diwali celebrations. \nRegular sessions resume Monday.\n\nHave a safe and happy holiday!\nPowerHouse Team`;
    } 
    else {
        subject.value = '';
        message.value = '';
    }
});
</script>
@endsection
