@extends('layouts.app')
@section('title', 'Trainer Profile')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0 p-4" 
                style="background: linear-gradient(145deg, rgba(255,255,255,0.15), rgba(255,255,255,0.05));
                       backdrop-filter: blur(12px);
                       border-radius: 16px;">
                
                <h4 class="text-center mb-4 fw-bold text-primary">
                    <i class="fas fa-user-circle me-2"></i> Trainer Profile
                </h4>

                {{-- Success Message --}}
                @if(session('success'))
                    <div class="alert alert-success text-center fw-semibold">{{ session('success') }}</div>
                @endif

                {{-- Error Messages --}}
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Profile Form --}}
                <form action="{{ route('trainer.profile.save') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name</label>
                        <input type="text" class="form-control bg-light text-dark border-0 rounded-3 shadow-sm" 
                            value="{{ auth()->user()->name }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" class="form-control bg-light text-dark border-0 rounded-3 shadow-sm"
                            value="{{ auth()->user()->email }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Phone</label>
                        <input type="text" name="phone" class="form-control bg-light border-0 rounded-3 shadow-sm"
                            value="{{ old('phone', $profile->phone ?? '') }}" placeholder="Enter phone number">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Specialization</label>
                        <select name="specialization" class="form-control bg-light border-0 rounded-3 shadow-sm">
                            <option value="">--Select specialization--</option>
                            @php
                                $specializations = [
                                    'Fitness Instructor',
                                    'Personal Trainer',
                                    'Strength Coach',
                                    'Physiologist',
                                    'Powerlifting Coach',
                                    'Yoga'
                                ];
                            @endphp
                            @foreach($specializations as $spec)
                                <option value="{{ $spec }}" 
                                    {{ old('specialization', $profile->specialization ?? '') == $spec ? 'selected' : '' }}>
                                    {{ $spec }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 rounded-3 shadow-sm fw-semibold">
                        <i class="fas fa-save me-1"></i> Save Profile
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
