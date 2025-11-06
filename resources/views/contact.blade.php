@extends('layouts.app')
@section('title', 'Contact Us - PowerHouse Gym')

@section('content')
<div class="container mt-5 mb-5">
    <div class="row justify-content-center align-items-center">
        <div class="col-md-8">
            <h2 class="text-center fw-bold mb-4 text-dark">ASK YOUR QUESTION HERE</h2>

            @if(session('success'))
                <div class="alert alert-success text-center">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('contact.submit') }}" class="p-4 bg-light shadow rounded">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-6">
                        <input type="text" name="name" class="form-control" placeholder="Name*" value="{{ old('name') }}" required>
                    </div>
                    <div class="col-md-6">
                        <input type="email" name="email" class="form-control" placeholder="Email*" value="{{ old('email') }}" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <input type="text" name="phone" class="form-control" placeholder="Phone Number" value="{{ old('phone') }}">
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="subject" class="form-control" placeholder="Subject" value="{{ old('subject') }}">
                    </div>
                </div>

                <div class="mb-3">
                    <textarea name="message" class="form-control" placeholder="Message *" rows="5" required>{{ old('message') }}</textarea>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-warning px-5 fw-bold">Send</button>
                </div>
            </form>
        </div>
        <div class="col-md-4 text-center d-none d-md-block">
            <img src="{{ asset('images/tra1.jpg') }}" alt="Gym Trainer" class="img-fluid rounded shadow">
        </div>
    </div>
</div>
@endsection
