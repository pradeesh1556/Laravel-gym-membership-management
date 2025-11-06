<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PowerHouse Gym')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* ====== Base ====== */
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #EEF2FF 0%, #E0E7FF 100%);
            margin: 0;
            padding: 0;
            color: #1E293B;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ====== Navbar ====== */
        .navbar {
            background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 100%) !important;
            box-shadow: 0 4px 20px rgba(79, 70, 229, 0.4);
            padding: 1rem 1.25rem;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .navbar-brand {
            color: #fff !important;
            font-weight: 800;
            font-size: 1.6rem;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .navbar-brand i {
            font-size: 1.6rem;
        }

        .nav-link {
            color: #E0E7FF !important;
            font-weight: 700; /* made bolder */
            font-size: 0.95rem;
            padding: 8px 12px !important;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #fff !important;
        }

        .nav-link.active {
            background: rgba(255, 255, 255, 0.25);
            color: #fff !important;
            font-weight: 800;
        }

        .logout-btn {
            background: #fff;
            color: #4F46E5;
            font-weight: 700; /* bold logout button text */
            border: none;
            border-radius: 8px;
            padding: 8px 16px;
            transition: 0.3s;
            white-space: nowrap;
        }

        .logout-btn:hover {
            background: #E0E7FF;
            transform: translateY(-2px);
        }

        /* ====== Keep admin navbar links in one line ====== */
        .navbar-nav {
            flex-wrap: nowrap !important;
            overflow-x: auto;
            white-space: nowrap;
            scrollbar-width: none;
            align-items: center;
        }

        .navbar-nav::-webkit-scrollbar {
            display: none;
        }

        /* ====== Main Container ====== */
        .container {
            background: #fff;
            border-radius: 20px;
            padding: 40px;
            margin-top: 40px;
            margin-bottom: 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        }

        /* ====== Dashboard Hero Section ====== */
        .dashboard-hero {
            background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 100%);
            border-radius: 20px;
            padding: 40px 30px;
            color: white;
            text-align: left;
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.3);
        }

        .dashboard-hero h1 {
            font-weight: 700;
            font-size: 2.2rem;
            margin-bottom: 10px;
        }

        .dashboard-hero p {
            font-size: 1rem;
            color: #E0E7FF;
        }

        /* ====== Stat Cards ====== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }

        .stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 25px 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            text-align: center;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(79, 70, 229, 0.2);
        }

        .stat-icon {
            font-size: 2rem;
            background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 100%);
            color: #fff;
            border-radius: 16px;
            width: 60px;
            height: 60px;
            line-height: 60px;
            margin: 0 auto 10px;
        }

        .stat-card h3 {
            font-weight: 700;
            font-size: 2rem;
            margin: 0;
        }

        .stat-card p {
            margin: 0;
            font-weight: 500;
            color: #475569;
        }

        /* ====== Footer ====== */
        footer {
            background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 100%);
            color: #fff;
            text-align: center;
            padding: 15px 0;
            font-weight: 600;
            margin-top: auto;
            border-top: 3px solid rgba(255, 255, 255, 0.2);
        }

        /* ====== Responsive ====== */
        @media (max-width: 768px) {
            .dashboard-hero h1 {
                font-size: 1.8rem;
            }

            .container {
                padding: 25px 20px;
            }

            .stat-card {
                padding: 20px 15px;
            }
        }
    </style>
</head>

<body>
    {{-- ====== Navbar ====== --}}
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="fa-solid fa-dumbbell"></i> PowerHouse Gym
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
                <ul class="navbar-nav mx-auto text-center">
                    @guest
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}">Register</a>
                        </li>
                    @else
                        @if(auth()->user()->role->name == 'Member')
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('member.plans') ? 'active' : '' }}" href="{{ route('member.plans') }}">Pricing</a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('member.dashboard') ? 'active' : '' }}" href="{{ route('member.dashboard') }}">My Profile</a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('member.services') ? 'active' : '' }}" href="{{ route('member.services') }}">Services</a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('member.trainer_plans.index') ? 'active' : '' }}" href="{{ route('member.trainer_plans.index') }}">Personalized Plans</a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About Us</a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact Us</a></li>
                        @elseif(auth()->user()->role->name == 'Trainer')
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('trainer.dashboard') ? 'active' : '' }}" href="{{ route('trainer.dashboard') }}">Home</a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('trainer.sessions') ? 'active' : '' }}" href="{{ route('trainer.sessions') }}">Sessions</a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('trainer.trainer_plans.index') ? 'active' : '' }}" href="{{ route('trainer.trainer_plans.index') }}">Assign Plan</a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('trainer_pdf_plans.index') ? 'active' : '' }}" href="{{ route('trainer_pdf_plans.index') }}">PDF</a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('trainer.attendance') ? 'active' : '' }}" href="{{ route('trainer.attendance') }}">Attendance</a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('trainer.profile') ? 'active' : '' }}" href="{{ route('trainer.profile') }}">My Profile</a></li>
                        @elseif(auth()->user()->role->name == 'Admin')
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.plans') ? 'active' : '' }}" href="{{ route('admin.plans') }}">Plans</a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.sessions') ? 'active' : '' }}" href="{{ route('admin.sessions') }}">Sessions</a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.memberships') ? 'active' : '' }}" href="{{ route('admin.memberships') }}">Memberships</a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.attendance') ? 'active' : '' }}" href="{{ route('admin.attendance') }}">Attendance</a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.trainers') ? 'active' : '' }}" href="{{ route('admin.trainers') }}">Trainers</a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.trainerAttendance') ? 'active' : '' }}" href="{{ route('admin.trainerAttendance') }}">Trainer log-ins</a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.members') ? 'active' : '' }}" href="{{ route('admin.members') }}">Members</a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.contact.messages') ? 'active' : '' }}" href="{{ route('admin.contact.messages') }}">Messages</a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.showMailForm') ? 'active' : '' }}" href="{{ route('admin.showMailForm') }}">Mail</a></li>
                        @endif
                    @endguest
                </ul>

                @auth
                <form method="POST" action="{{ route('logout') }}" class="d-flex align-items-center ms-3">
                    @csrf
                    <button class="logout-btn btn-sm">Logout</button>
                </form>
                @endauth
            </div>
        </div>
    </nav>

    {{-- ====== Main Content ====== --}}
    <div class="container">
        @yield('content')
    </div>

    @yield('script')

    {{-- ====== Footer ====== --}}
    <footer>
        © 2025 PowerHouse Gym — All Rights Reserved.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
