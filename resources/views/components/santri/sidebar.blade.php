<!-- ========== Left Sidebar Start ========== -->
<div class="leftside-menu">
    <!-- LOGO -->
    <a href="index.html" class="logo text-center logo-light">
        <span class="logo-lg">
            <img src="../assets/images/logo.png" alt="" height="72" />
        </span>
        <span class="logo-sm">
            <img src="../assets/images/logo_sm.png" alt="" height="36" />
        </span>
    </a>

    <!-- LOGO -->
    <a href="index.html" class="logo text-center logo-dark">
        <span class="logo-lg">
            <img src="assets/images/logo-dark.png" alt="" height="72" />
        </span>
        <span class="logo-sm">
            <img src="assets/images/logo_sm_dark.png" alt="" height="36" />
        </span>
    </a>

    <div class="h-100" id="leftside-menu-container" data-simplebar="">
        <!--- Sidemenu -->
        <ul class="side-nav">
            <li class="side-nav-title side-nav-item">Navigation</li>

            <li class="side-nav-item">
                <a data-bs-toggle="collapse" href="#sidebarDashboards" aria-expanded="false"
                    aria-controls="sidebarDashboards" class="side-nav-link">
                    <i class="uil-home-alt"></i>
                    <span> Dashboards </span>
                </a>
                <div class="collapse" id="sidebarDashboards">
                    <ul class="side-nav-second-level">
                        <li>
                            <a href="{{ route('santri.dashboard') }}">Home</a>
                        </li>
                        <li>
                            <a href="{{ route('santri.dashboard.lembaga') }}">Lembaga</a>
                        </li>
                    </ul>
                </div>
            </li>

            <li class="side-nav-title side-nav-item">Santri</li>
            <li class="side-nav-item">
                <a data-bs-toggle="collapse" href="#sidebarSantri" aria-expanded="false" aria-controls="sidebarSantri"
                    class="side-nav-link">
                    <i class="uil-user"></i>
                    <span> Santri </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebarSantri">
                    <ul class="side-nav-second-level">
                        <li>
                            <a href="{{ Route('santri.profile') }}">Profil Santri</a>
                        </li>
                        <li>
                            <a href="{{ Route('santri.spp') }}">Riwayat Pembayaran SPP</a>
                        </li>
                        <li>
                            <a href="{{ Route('santri.absen') }}">Riwayat Absensi</a>
                        </li>
                    </ul>
                </div>
            </li>
        </ul>

        <!-- End Sidebar -->

        <div class="clearfix"></div>
    </div>
    <!-- Sidebar -left -->
</div>
<!-- Left Sidebar End -->

