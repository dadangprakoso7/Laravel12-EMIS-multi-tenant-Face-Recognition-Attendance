<div class="content-page">
    <div class="content">
        <!-- Topbar Start -->
        <div class="navbar-custom">
            <ul class="list-unstyled topbar-menu float-end mb-0">
                <li class="dropdown notification-list">
                    <a class="nav-link dropdown-toggle nav-user arrow-none me-0" data-bs-toggle="dropdown" href="#"
                        role="button" aria-haspopup="false" aria-expanded="false">
                        <span class="account-user-avatar">
                            <img src="{{ url('assets/assets/images/logo.png') }}" alt="user-image" />
                        </span>
                        <span>
                            <span class="account-user-name {{ Auth::check() ? '' : 'text-info' }}">
                                {{ Auth::check() ? Auth::user()->name ?? 'N/A' : 'N/A' }}
                            </span>
                            <span class="account-position {{ Auth::check() ? '' : 'text-info' }}">
                                @if (Auth::check())
                                    @if (Auth::user()->role == 'lpq')
                                        Pengelola Lembaga
                                    @elseif (Auth::user()->role == 'admin')
                                        Admin
                                    @else
                                        N/A
                                    @endif
                                @else
                                    N/A
                                @endif
                            </span>
                        </span>
                    </a>

                    <div
                        class="dropdown-menu dropdown-menu-end dropdown-menu-animated topbar-dropdown-menu profile-dropdown">
                        @if (Auth::check())
                            <!-- Sudah login -->
                            <div class="dropdown-header noti-title">
                                <h6 class="text-overflow m-0">Welcome !</h6>
                            </div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item notify-item">
                                    <i class="mdi mdi-logout me-1"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        @else
                            <!-- Belum login -->
                            <a href="{{ route('login') }}" class="dropdown-item notify-item text-info">
                                <i class="mdi mdi-login me-1"></i>
                                <span>Login</span>
                            </a>
                        @endif
                    </div>
                </li>

            </ul>
            <button class="button-menu-mobile open-left">
                <i class="mdi mdi-menu"></i>
            </button>
        </div>
        <!-- end Topbar -->

        <!-- Start Content-->
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box">
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item active">Home</li>
                            </ol>
                        </div>
                        <h4 class="page-title"></h4>
                    </div>
                </div>
            </div>
            <!-- end page title -->
