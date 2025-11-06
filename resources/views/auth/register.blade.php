<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register - PowerHouse Gym</title>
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
      padding: 20px;
    }

    .container {
      display: flex;
      background: #fff;
      border-radius: 16px;
      overflow: hidden;
      width: 100%;
      max-width: 1100px;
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

    .logo {
      display: flex;
      align-items: center;
      margin-bottom: 25px;
      z-index: 2;
    }

    .logo-icon {
      font-size: 38px;
      background: white;
      color: #7c3aed;
      border-radius: 12px;
      padding: 10px;
      margin-right: 15px;
      box-shadow: 0 4px 10px rgba(255, 255, 255, 0.3);
    }

    .logo-text {
      font-size: 26px;
      font-weight: 700;
      letter-spacing: 1px;
    }

    .brand-heading {
      font-size: 36px;
      font-weight: 800;
      line-height: 1.2;
      margin-bottom: 15px;
      z-index: 2;
    }

    .brand-subheading {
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
    .register-section {
      flex: 1;
      background: #f9fafb;
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 60px 50px;
    }

    .register-header {
      text-align: center;
      margin-bottom: 40px;
    }

    .register-title {
      font-size: 30px;
      font-weight: 700;
      color: #4f46e5;
    }

    .register-subtitle {
      color: #6b7280;
      font-size: 15px;
      margin-top: 5px;
    }

    .alert {
      padding: 15px;
      border-radius: 10px;
      margin-bottom: 25px;
      text-align: center;
      font-weight: 600;
      background: rgba(220, 53, 69, 0.15);
      border: 1px solid rgba(220, 53, 69, 0.4);
      color: #b91c1c;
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

    .form-control,
    .form-select {
      width: 100%;
      padding: 15px 15px 15px 45px;
      border: 1px solid #ddd;
      border-radius: 10px;
      background: #fff;
      font-size: 15px;
      color: #333;
      transition: all 0.3s ease;
      appearance: none;
    }

    .form-select {
      background: #fff
        url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%237c3aed' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e")
        no-repeat right 15px center/16px 12px;
      padding-right: 50px;
      cursor: pointer;
    }

    .form-control:focus,
    .form-select:focus {
      outline: none;
      border-color: #7c3aed;
      box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.2);
    }

    .form-control::placeholder {
      color: #9ca3af;
    }

    .register-btn {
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
      margin-top: 10px;
    }

    .register-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(99, 102, 241, 0.5);
    }

    .login-link {
      text-align: center;
      margin-top: 25px;
      color: #6b7280;
    }

    .login-link a {
      color: #7c3aed;
      text-decoration: none;
      font-weight: 600;
    }

    .login-link a:hover {
      text-decoration: underline;
    }

    @media (max-width: 992px) {
      .container {
        flex-direction: column;
      }
      .brand-section,
      .register-section {
        padding: 40px 30px;
      }
    }

    @media (max-width: 576px) {
      .brand-heading {
        font-size: 28px;
      }
      .register-header h2 {
        font-size: 26px;
      }
    }
  </style>
</head>

<body>
  <div class="container">
    <!-- LEFT SIDE -->
    <div class="brand-section">
      <div class="logo">
        <i class="fas fa-dumbbell logo-icon"></i>
        <span class="logo-text">POWERHOUSE GYM</span>
      </div>

      <h1 class="brand-heading">Start Your Fitness Journey Today</h1>
      <p class="brand-subheading">
        Join our community of fitness enthusiasts and transform your life with state-of-the-art facilities and expert guidance.
      </p>

      <div class="features">
        <div class="feature"><i class="fas fa-user-plus"></i> Quick and easy registration</div>
        <div class="feature"><i class="fas fa-dumbbell"></i> Access to premium equipment</div>
        <div class="feature"><i class="fas fa-users"></i> Join our fitness community</div>
      </div>
    </div>

    <!-- RIGHT SIDE -->
    <div class="register-section">
      <div class="register-header">
        <h2 class="register-title">Register</h2>
        <p class="register-subtitle">Create your account and start your fitness journey</p>
      </div>

    @if($errors->any())
       <div class="alert">
       <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
       </div>
    @endif


      <form method="POST" action="{{ route('register.submit') }}">
        @csrf
        <div class="form-group">
          <i class="fas fa-user"></i>
          <input type="text" name="name" class="form-control" placeholder="Full Name" required />
        </div>

        <div class="form-group">
          <i class="fas fa-envelope"></i>
          <input type="email" name="email" class="form-control" placeholder="Email" required />
        </div>

        <div class="form-group">
          <i class="fas fa-user-tag"></i>
          <select name="role" class="form-select" required>
            <option value="">Select Role</option>
            <option value="Member">Member</option>
            <option value="Trainer">Trainer</option>
            <option value="Admin">Admin</option>
          </select>
        </div>

        <div class="form-group">
          <i class="fas fa-lock"></i>
          <input type="password" name="password" class="form-control" placeholder="Password" required />
        </div>

        <div class="form-group">
          <i class="fas fa-lock"></i>
          <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required />
        </div>

        <button type="submit" class="register-btn">Register</button>
      </form>

      <div class="login-link">
        Already have an account?
        <a href="{{ route('login') }}">Login</a>
      </div>
    </div>
  </div>
</body>
</html>
