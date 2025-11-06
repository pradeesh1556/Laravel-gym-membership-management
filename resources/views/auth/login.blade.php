<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login - PowerHouse Gym</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      background: linear-gradient(135deg, #6366f1, #7c3aed, #9333ea);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-container {
      display: flex;
      background: #fff;
      border-radius: 16px;
      overflow: hidden;
      width: 100%;
      max-width: 1000px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    /* LEFT SECTION */
    .brand-section {
      flex: 1;
      background: linear-gradient(135deg, #4f46e5, #7c3aed);
      color: white;
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 60px 50px;
      position: relative;
      z-index: 1;
    }

    .brand-section::before {
      content: "";
      position: absolute;
      top: 0;
      right: 0;
      bottom: 0;
      left: 0;
      background: radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.15), transparent 70%);
      z-index: 0;
    }

    .brand-logo {
      display: flex;
      align-items: center;
      margin-bottom: 25px;
      z-index: 2;
    }

    .brand-logo i {
      font-size: 40px;
      background: white;
      color: #7c3aed;
      border-radius: 12px;
      padding: 10px;
      margin-right: 15px;
      box-shadow: 0 4px 10px rgba(255, 255, 255, 0.3);
    }

    .brand-name {
      font-size: 28px;
      font-weight: 700;
      letter-spacing: 1px;
    }

    .brand-heading {
      font-size: 34px;
      font-weight: 800;
      margin-bottom: 15px;
      line-height: 1.2;
      z-index: 2;
    }

    .brand-sub {
      font-size: 17px;
      opacity: 0.9;
      margin-bottom: 25px;
      z-index: 2;
    }

    .features {
      display: flex;
      flex-direction: column;
      gap: 15px;
      z-index: 2;
    }

    .feature {
      display: flex;
      align-items: center;
      font-size: 15px;
    }

    .feature i {
      background: rgba(255, 255, 255, 0.2);
      color: #fff;
      border-radius: 50%;
      padding: 10px;
      font-size: 16px;
      margin-right: 12px;
    }

    /* RIGHT SECTION */
    .login-section {
      flex: 1;
      background: #f9fafb;
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 60px 50px;
      z-index: 2;
    }

    .login-header {
      text-align: center;
      margin-bottom: 40px;
    }

    .login-header h2 {
      font-size: 30px;
      font-weight: 700;
      color: #4f46e5;
    }

    .login-header p {
      color: #6b7280;
      font-size: 15px;
      margin-top: 5px;
    }

    .form-group {
      position: relative;
      margin-bottom: 25px;
    }

    .form-group i {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #7c3aed;
      font-size: 18px;
    }

    .form-control {
      width: 100%;
      padding: 15px 15px 15px 45px;
      border: 1px solid #ddd;
      border-radius: 10px;
      background: #fff;
      font-size: 15px;
      color: #333;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      outline: none;
      border-color: #7c3aed;
      box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.2);
    }

    .forgot-password {
      text-align: right;
      margin-bottom: 20px;
    }

    .forgot-password a {
      color: #7c3aed;
      font-size: 14px;
      text-decoration: none;
      font-weight: 600;
    }

    .forgot-password a:hover {
      text-decoration: underline;
    }

    .login-btn {
      width: 100%;
      padding: 14px;
      background: linear-gradient(135deg, #6366f1, #7c3aed);
      border: none;
      border-radius: 10px;
      color: #fff;
      font-size: 16px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
    }

    .login-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(99, 102, 241, 0.5);
    }

    .register-link {
      text-align: center;
      margin-top: 25px;
      color: #6b7280;
    }

    .register-link a {
      color: #7c3aed;
      text-decoration: none;
      font-weight: 600;
    }

    .register-link a:hover {
      text-decoration: underline;
    }

    /* Responsive */
    @media (max-width: 992px) {
      .login-container {
        flex-direction: column;
      }
      .brand-section,
      .login-section {
        padding: 40px 30px;
      }
    }

    @media (max-width: 576px) {
      .brand-heading {
        font-size: 28px;
      }
      .login-header h2 {
        font-size: 26px;
      }
    }
  </style>
</head>

<body>
  <div class="login-container">
    <!-- LEFT SIDE -->
    <div class="brand-section">
      <div class="brand-logo">
        <i class="fas fa-dumbbell"></i>
        <span class="brand-name">POWERHOUSE GYM</span>
      </div>

      <h1 class="brand-heading">Transform Your Body,<br>Elevate Your Life</h1>
      <p class="brand-sub">
        Join thousands of members who have achieved their fitness goals with our state-of-the-art facilities and expert trainers.
      </p>

      <div class="features">
        <div class="feature"><i class="fas fa-dumbbell"></i> State-of-the-art equipment</div>
        <div class="feature"><i class="fas fa-user-tie"></i> Expert personal trainers</div>
        <div class="feature"><i class="fas fa-clock"></i> 24/7 access for members</div>
      </div>
    </div>

    <!-- RIGHT SIDE -->
    <div class="login-section">
      <div class="login-header">
        <h2>Login</h2>
        <p>Access your fitness dashboard</p>
      </div>

      <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <div class="form-group">
          <i class="fas fa-envelope"></i>
          <input type="email" name="email" class="form-control" placeholder="Enter your email" required />
        </div>

        <div class="form-group">
          <i class="fas fa-lock"></i>
          <input type="password" name="password" class="form-control" placeholder="Enter your password" required />
        </div>

        <div class="forgot-password">
          <a href="{{ route('password.request') }}">Forgot Password?</a>
        </div>

        <button type="submit" class="login-btn">Login</button>

        <div class="register-link">
          Don’t have an account?
          <a href="{{ route('register') }}">Register Now</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
