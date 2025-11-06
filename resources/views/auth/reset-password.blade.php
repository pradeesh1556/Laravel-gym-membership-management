<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - PowerHouse Gym</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .reset-password-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 40px 20px;
            width: 100%;
        }

        .reset-password-wrapper {
            display: flex;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            width: 100%;
            max-width: 950px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .reset-password-wrapper:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
        }

        /* Left Side - Branding */
        .brand-section {
            background: linear-gradient(135deg, #7e57c2 0%, #5e35b1 100%);
            color: white;
            padding: 70px 50px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .brand-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.05);
            transform: rotate(30deg);
        }

        .brand-section h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
            z-index: 1;
        }

        .brand-section p {
            font-size: 1.1rem;
            margin-bottom: 40px;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }

        .brand-feature {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            font-size: 1rem;
            position: relative;
            z-index: 1;
            transition: transform 0.2s ease;
        }

        .brand-feature:hover {
            transform: translateX(5px);
        }

        .brand-feature i {
            margin-right: 15px;
            font-size: 1.2rem;
            color: #fff;
            width: 24px;
            text-align: center;
        }

        /* Right Side - Form */
        .reset-password-card {
            flex: 1;
            padding: 70px 50px;
            background: #fff;
            text-align: left;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .reset-password-card h3 {
            color: #5e35b1;
            font-weight: 700;
            margin-bottom: 10px;
            font-size: 1.8rem;
        }

        .reset-password-card p {
            color: #666;
            font-size: 1rem;
            margin-bottom: 30px;
            line-height: 1.5;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 10px;
            font-size: 0.9rem;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 500;
        }

        .alert-error {
            background: #ffebee;
            color: #d32f2f;
            border: 1px solid #ffcdd2;
        }

        .alert-success {
            background: #e8f5e9;
            color: #388e3c;
            border: 1px solid #c8e6c9;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon i {
            position: absolute;
            top: 50%;
            left: 18px;
            transform: translateY(-50%);
            color: #7e57c2;
            font-size: 1.1rem;
        }

        .input-with-icon input {
            width: 100%;
            padding: 15px 50px;
            border: 1.5px solid #e0e0e0;
            border-radius: 12px;
            font-size: 1rem;
            outline: none;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
        }

        .input-with-icon input:focus {
            border-color: #7e57c2;
            box-shadow: 0 0 0 3px rgba(126, 87, 194, 0.2);
        }

        .submit-btn {
            width: 100%;
            background: linear-gradient(90deg, #7e57c2, #5e35b1);
            color: #fff;
            border: none;
            padding: 15px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            font-size: 1.05rem;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
            box-shadow: 0 4px 15px rgba(94, 53, 177, 0.3);
        }

        .submit-btn:hover {
            background: linear-gradient(90deg, #5e35b1, #4527a0);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(94, 53, 177, 0.4);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .back-link {
            margin-top: 25px;
            text-align: center;
        }

        .back-link a {
            text-decoration: none;
            color: #5e35b1;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .back-link a:hover {
            color: #4527a0;
            text-decoration: underline;
        }

        @media (max-width: 900px) {
            .reset-password-wrapper {
                flex-direction: column;
                max-width: 500px;
            }

            .brand-section {
                padding: 50px 30px;
                text-align: center;
            }

            .reset-password-card {
                padding: 50px 30px;
            }
        }

        @media (max-width: 480px) {
            .reset-password-container {
                padding: 20px 15px;
            }
            
            .brand-section, .reset-password-card {
                padding: 40px 25px;
            }
            
            .brand-section h2 {
                font-size: 1.7rem;
            }
            
            .reset-password-card h3 {
                font-size: 1.6rem;
            }
        }
    </style>
</head>
<body>
    <div class="reset-password-container">
        <div class="reset-password-wrapper">
            <!-- Left Section -->
            <div class="brand-section">
                <h2>POWERHOUSE GYM</h2>
                <p>Transform Your Body, Elevate Your Life</p>
                <div class="brand-feature"><i class="fas fa-dumbbell"></i> State-of-the-art equipment</div>
                <div class="brand-feature"><i class="fas fa-user"></i> Expert personal trainers</div>
                <div class="brand-feature"><i class="fas fa-clock"></i> 24/7 access for members</div>
            </div>

            <!-- Right Section -->
            <div class="reset-password-card">
                <h3>Reset Password</h3>
                <p>Enter your new password to regain access to your account.</p>

                <!-- This would be dynamically populated in your Laravel app -->
                
                @if(session('error'))
                    <div class="alert alert-error">{{ session('error') }}</div>
                @endif
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
               

                <form action="{{ route('password.update') }}" method="POST" class="password-form">
                    @csrf
                    <input type="hidden" name="email" value="{{ $email }}">

                    <div class="form-group">
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" name="password" required placeholder="Enter new password">
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" name="password_confirmation" required placeholder="Confirm new password">
                        </div>
                    </div>

                    <button type="submit" class="submit-btn">Reset Password</button>
                </form>

                <div class="back-link">
                    <a href="{{ route('login') }}"><i class="fas fa-arrow-left"></i> Back to Login</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>