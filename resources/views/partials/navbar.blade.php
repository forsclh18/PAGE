<style>
    /* Warna kustom untuk navbar */
    .navbar-default .navbar-nav > li > a:hover,
    .navbar-default .navbar-nav > li > a:focus {
        color: #00A885 !important;
    }
    .navbar-default .navbar-nav > .active > a,
    .navbar-default .navbar-nav > .active > a:hover,
    .navbar-default .navbar-nav > .active > a:focus {
        color: #00A885 !important;
        background: transparent !important;
    }
    .dropdown-menu > li > a:hover,
    .dropdown-menu > li > a:focus {
        background-color: #00A885 !important;
        color: #fff !important;
    }
    .navbar-brand span {
        color: #00A885;
    }
    .navbar-default .navbar-nav > .open > a,
    .navbar-default .navbar-nav > .open > a:hover,
    .navbar-default .navbar-nav > .open > a:focus {
        color: #00A885 !important;
        background: transparent !important;
    }
    .attr-nav .dropdown-menu {
        border-top: 3px solid #00A885 !important;
    }
    .top-search .input-group-addon {
        background: #00A885 !important;
        border-color: #00A885 !important;
        color: #fff !important;
    }

    /* Logo responsif */
    .navbar-brand > img {
        width: auto !important;
        height: 40px !important;
        display: inline-block !important;
        transition: all 0.3s ease;
    }
    @media (max-width: 991px) {
        .navbar-brand > img { height: 35px !important; }
    }
    @media (max-width: 767px) {
        .navbar-brand { padding: 8px 0 !important; }
        .navbar-brand > img { height: 30px !important; }
    }
    @media (max-width: 480px) {
        .navbar-brand > img { height: 25px !important; }
    }
</style>

<!-- Navbar -->
<nav class="navbar navbar-default bootsnav navbar-fixed">
    <!-- Start Top Search -->
    <div class="top-search">
        <div class="container">
            <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-search"></i></span>
                <input type="text" class="form-control" placeholder="Search">
                <span class="input-group-addon close-search"><i class="fa fa-times"></i></span>
            </div>
        </div>
    </div>
    <!-- End Top Search -->

    <div class="container">
        <div class="attr-nav">
            <ul>
                @auth
                    @if(Auth::user()->isAdmin())
                        <!-- Admin / Super Admin: tampilkan dropdown lengkap -->
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                <i class="fa fa-user"></i> {{ Auth::user()->name }}
                                <b class="caret"></b>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a href="{{ route('admin.dashboard') }}"><i class="fa fa-dashboard"></i> Dashboard</a></li>
                                <li><a href="{{ route('admin.sliders.index') }}"><i class="fa fa-images"></i> Sliders (Home)</a></li>
                                <li><a href="{{ route('admin.services.index') }}"><i class="fa fa-cogs"></i> Services</a></li>
                                <li><a href="{{ route('admin.portfolios.index') }}"><i class="fa fa-folder-open"></i> Portfolio</a></li>
                                <li><a href="{{ route('admin.teams.index') }}"><i class="fa fa-users"></i> Team</a></li>
                                <li><a href="{{ route('admin.users.index') }}"><i class="fas fa-user"></i> Users</a></li>
                                <li><a href="{{ route('admin.messages.index') }}"><i class="fa fa-envelope"></i> Messages</a></li>
                                <li><a href="{{ route('admin.testimonials.index') }}"><i class="fas fa-star"></i> Testimonials</a></li>
                                <li><a href="{{ route('admin.profile.edit') }}"><i class="fa fa-building"></i> Company Profile</a></li>
                                <li><a href="{{ route('admin.business-images.index') }}"><i class="fa fa-image"></i> Business Images</a></li>
                                <li><a href="{{ url('/') }}"><i class="fa fa-home"></i> View Landing Page</a></li>
                                <li>
                                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fa fa-sign-out"></i> Logout
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @else
                        <!-- User biasa (role 'user'): tampilkan nama user dengan dropdown hanya logout -->
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                <i class="fa fa-user"></i> {{ Auth::user()->name }}
                                <b class="caret"></b>
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fa fa-sign-out"></i> Logout
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endif
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                @else
                    <!-- Belum login -->
                    <li><a href="{{ route('login') }}"><i class="fa fa-sign-in"></i> Login</a></li>
                    <li><a href="{{ route('register') }}"><i class="fa fa-user-plus"></i> Register</a></li>
                @endauth
            </ul>
        </div>

        <!-- Start Header Navigation -->
        <div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu">
                <i class="fa fa-bars"></i>
            </button>
            <a class="navbar-brand" href="#home">
                <img src="https://th.bing.com/th/id/OIP.m9BItwrCu-S89RFxA_zqsAHaC2?w=349&h=134&c=7&r=0&o=7&pid=1.7&rm=3"
                     alt="RZF Software Logo" style="height: 40px; width: auto; display: inline-block;">
            </a>
        </div>
        <!-- End Header Navigation -->

        <!-- navbar menu -->
        <div class="collapse navbar-collapse" id="navbar-menu">
            <ul class="nav navbar-nav navbar-right">
                <li><a href="#home">Home</a></li>
                <li><a href="#features">About</a></li>
                <li><a href="#business">Service</a></li>
                <li><a href="#product">Portfolio</a></li>
                <li><a href="#test">Testimonials</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </div><!-- /.navbar-collapse -->
    </div>
</nav>