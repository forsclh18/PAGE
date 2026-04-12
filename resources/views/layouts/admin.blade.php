<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f6f9;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100%;
            background: #1e293b;
            color: white;
            z-index: 1000;
        }

        .sidebar-header {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid #334155;
        }

        .sidebar-header h4 {
            margin: 0;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .sidebar-menu .nav-link {
            padding: 12px 20px;
            color: #cbd5e1;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            transition: all 0.3s;
        }

        .sidebar-menu .nav-link:hover,
        .sidebar-menu .nav-link.active {
            background: #334155;
            color: white;
        }

        .sidebar-menu .nav-link i {
            width: 20px;
        }

        .main-content {
            margin-left: 260px;
            padding: 20px;
        }

        .top-navbar {
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-title {
            margin: 0;
            font-size: 1.2rem;
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h4>
                <span style="color:#00A885;">RZF</span>
                <span>Software</span>
            </h4>

            <small>Admin Panel</small>
        </div>
        <div class="sidebar-menu">
            <a href="{{ route('admin.dashboard') }}"
                class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="{{ route('admin.sliders.index') }}"
                class="nav-link {{ request()->routeIs('admin.sliders.*') ? 'active' : '' }}">
                <i class="fas fa-images"></i> Sliders (Home)
            </a>
            <a href="{{ route('admin.services.index') }}"
                class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                <i class="fas fa-cogs"></i> Services
            </a>
            <a href="{{ route('admin.portfolios.index') }}"
                class="nav-link {{ request()->routeIs('admin.portfolios.*') ? 'active' : '' }}">
                <i class="fas fa-folder-open"></i> Portfolio
            </a>
            <a href="{{ route('admin.teams.index') }}"
                class="nav-link {{ request()->routeIs('admin.teams.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Team
            </a>
            <a href="{{ route('admin.users.index') }}"
                class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="fas fa-user"></i> Users
            </a>
            <a href="{{ route('admin.messages.index') }}"
                class="nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                <i class="fas fa-envelope"></i> Messages
            </a>
            <a href="{{ route('admin.testimonials.index') }}"
                class="nav-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
                <i class="fas fa-star"></i> Testimonials
            </a>
            <a href="{{ route('admin.profile.edit') }}"
                class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                <i class="fas fa-building"></i> Company Profile
            </a>
            <a href="{{ route('admin.business-images.index') }}" class="nav-link">
                <i class="fas fa-images"></i> Business Images
            </a>
            <hr style="border-color: #334155; margin: 10px 20px;">
            <a href="{{ url('/') }}" class="nav-link">
                <i class="fas fa-home"></i> View Landing Page
            </a>
            <a href="{{ route('logout') }}" class="nav-link"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
        </div>
    </div>

    <div class="main-content">
        <div class="top-navbar">
            <h4 class="page-title">@yield('title')</h4>
            <div><i class="fas fa-user-circle me-1"></i> {{ Auth::user()->name ?? 'Admin' }}</div>
        </div>
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
