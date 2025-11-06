@extends('layouts.app')

@section('title', 'Forgot Password - PowerHouse Gym')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #7f00ff, #e100ff);
        font-family: 'Poppins', sans-serif;
        margin: 0;
        padding: 0;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: hidden;
    }

    /* Remove footer spacing */
    footer {
        display: none !important;
    }

    .forgot-password-container {
        display: flex;
        max-width: 950px;
        width: 100%;
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        margin: 0 auto;
    }

    .forgot-left {
        flex: 1;
        background: linear-gradient(135deg, #8e2de2, #4a00e0);
        color: #fff;
        padding: 60px 50px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .forgot-left h2 {
        font-weight: 700;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .forgot-left p {
        font-size: 15px;
        opacity: 0.9;
        margin-bottom: 30px;
    }

    .feature {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
        font-size: 15px;
    }

    .feature i {
        background: white;
        color: #6a0dad;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-right: 10px;
    }

    .forgot-right {
        flex: 1;
        padding: 60px 50px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .card-header h3 {
        color: #4a00e0;
        font-weight: 700;
        margin-bottom: 10px;
        font-size: 24px;
    }

    .card-header p {
        color: #666;
        margin-bottom: 30px;
        font-size: 15px;
    }

    .input-with-icon {
        position: relative;
        margin-bottom: 20px;
    }

    .input-with-icon i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #888;
    }

    .input-with-icon input {
        width: 100%;
        padding: 12px 15px 12px 45px;
        border-radius: 8px;
        border: 1px solid #ddd;
        font-size: 15px;
        transition: all 0.3s;
    }

    .input-with-icon input:focus {
        border-color: #6a0dad;
        box-shadow: 0 0 5px rgba(106, 13, 173, 0.3);
        outline: none;
    }

    .submit-btn {
        width: 100%;
        background: linear-gradient(135deg, #7f00ff, #e100ff);
        color: white;
        font-weight: 600;
        border: none;
        border-radius: 8px;
        padding: 12px;
        transition: all 0.3s;
        cursor: pointer;
    }

    .submit-btn:hover {
        opacity: 0.9;
        transform: translateY(-1px);
    }

    .back-link {
        text-align: center;
        margin-top: 20px;
    }

    .login-link {
        color: #7f00ff;
        text-decoration: none;
        font-weight: 600;
    }

    .login-link:hover {
        text-decoration: underline;
    }

    .alert {
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 15px;
        font-size: 14px;
        text-align: center;
    }

    .alert-success {
        background: #e0ffe0;
        color: #2e7d32;
    }

    .alert-error {
        background: #ffe0e0;
        color: #c62828;
    }

    /* Responsive layout */
    @media (max-width: 768px) {
        body {
            height: auto;
            padding: 40px 0;
        }
        .forgot-password-container {
            flex-direction: column;
            margin: 20px;
        }
        .forgot-left, .forgot-right {
            padding: 40px 30px;
            text-align: center;
        }
        .feature {
            justify-content: center;
        }
    }
</style>

<div class="forgot-password-container">
    <div class="forgot-left">
        <div class="logo">
            <h2>POWERHOUSE GYM</h2>
            <p>Transform Your Body, Elevate Your Life</p>
        </div>
        <div class="feature"><i class="fas fa-dumbbell"></i> State-of-the-art equipment</div>
        <div class="feature"><i class="fas fa-user"></i> Expert personal trainers</div>
        <div class="feature"><i class="fas fa-clock"></i> 24/7 access for members</div>
    </div>

    <div class="forgot-right">
        <div class="card-header">
            <h3>Forgot Password</h3>
            <p>Enter your registered email to reset your password</p>
        </div>

        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="password-form">
            @csrf
            <div class="form-group">
                <div class="input-with-icon">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" required placeholder="Enter your email address">
                </div>
            </div>
            <button type="submit" class="submit-btn">Find My Account</button>
        </form>

        <div class="back-link">
            <p>Remember your password?
                <a href="{{ route('login') }}" class="login-link">Back to Login</a>
            </p>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
@endsection
