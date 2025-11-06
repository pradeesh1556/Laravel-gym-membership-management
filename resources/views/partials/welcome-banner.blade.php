<div class="welcome-user-banner">
    @if(Auth::check())
        <div class="welcome-content">
            <div class="welcome-icon">
                <i class="fas fa-user-circle"></i>
            </div>
            <div class="welcome-text">
                <h3 class="welcome-title">Welcome, {{ Auth::user()->name }}!</h3>
                <p class="welcome-subtitle">
                    You are logged in as 
                    <span class="user-role">{{ Auth::user()->role->name ?? 'Member' }}</span>
                </p>
            </div>
        </div>
        <div class="welcome-decoration">
            <div class="decoration-circle circle-1"></div>
            <div class="decoration-circle circle-2"></div>
            <div class="decoration-circle circle-3"></div>
        </div>
    @else
        <div class="welcome-content">
            <div class="welcome-icon">
                <i class="fas fa-user-clock"></i>
            </div>
            <div class="welcome-text">
                <h3 class="welcome-title">Welcome, Guest!</h3>
                <p class="welcome-subtitle">
                    Please <a href="{{ route('login') }}" class="login-link">log in</a> to continue.
                </p>
            </div>
        </div>
        <div class="welcome-decoration">
            <div class="decoration-circle circle-1"></div>
            <div class="decoration-circle circle-2"></div>
            <div class="decoration-circle circle-3"></div>
        </div>
    @endif
</div>

<style>
.welcome-user-banner {
    background: linear-gradient(135deg, rgba(0, 27, 72, 0.1) 0%, rgba(1, 36, 96, 0.15) 100%);
    border: 1px solid rgba(0, 191, 255, 0.2);
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 24px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    position: relative;
    overflow: hidden;
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
}

.welcome-user-banner:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    border-color: rgba(0, 191, 255, 0.4);
}

.welcome-content {
    display: flex;
    align-items: center;
    position: relative;
    z-index: 2;
}

.welcome-icon {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: linear-gradient(135deg, #00BFFF, #0077CC);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 20px;
    box-shadow: 0 6px 15px rgba(0, 191, 255, 0.3);
    flex-shrink: 0;
}

.welcome-icon i {
    font-size: 32px;
    color: white;
}

.welcome-text {
    flex: 1;
}

.welcome-title {
    font-size: 1.75rem;
    font-weight: 700;
    margin-bottom: 8px;
    background: linear-gradient(135deg, #001B48, #00BFFF);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.welcome-subtitle {
    font-size: 1.1rem;
    color: #4a5568;
    margin-bottom: 0;
    font-weight: 500;
}

.user-role {
    color: #00BFFF;
    font-weight: 700;
    text-transform: capitalize;
    background: rgba(0, 191, 255, 0.1);
    padding: 2px 8px;
    border-radius: 6px;
}

.login-link {
    color: #00BFFF;
    font-weight: 600;
    text-decoration: none;
    position: relative;
    transition: all 0.3s ease;
}

.login-link:hover {
    color: #0077CC;
}

.login-link::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 0;
    height: 2px;
    background: #00BFFF;
    transition: width 0.3s ease;
}

.login-link:hover::after {
    width: 100%;
}

.welcome-decoration {
    position: absolute;
    top: 0;
    right: 0;
    bottom: 0;
    left: 0;
    overflow: hidden;
    z-index: 1;
}

.decoration-circle {
    position: absolute;
    border-radius: 50%;
    background: rgba(0, 191, 255, 0.05);
}

.circle-1 {
    width: 120px;
    height: 120px;
    top: -40px;
    right: -40px;
}

.circle-2 {
    width: 80px;
    height: 80px;
    bottom: -20px;
    left: -20px;
}

.circle-3 {
    width: 60px;
    height: 60px;
    top: 50%;
    right: 30%;
}

/* Animation for circles */
@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

.circle-1 {
    animation: float 6s ease-in-out infinite;
}

.circle-2 {
    animation: float 7s ease-in-out infinite 1s;
}

.circle-3 {
    animation: float 5s ease-in-out infinite 0.5s;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .welcome-content {
        flex-direction: column;
        text-align: center;
    }
    
    .welcome-icon {
        margin-right: 0;
        margin-bottom: 16px;
    }
    
    .welcome-title {
        font-size: 1.5rem;
    }
    
    .welcome-subtitle {
        font-size: 1rem;
    }
}

@media (max-width: 480px) {
    .welcome-user-banner {
        padding: 20px;
    }
    
    .welcome-icon {
        width: 60px;
        height: 60px;
    }
    
    .welcome-icon i {
        font-size: 28px;
    }
    
    .welcome-title {
        font-size: 1.3rem;
    }
}
</style>

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">