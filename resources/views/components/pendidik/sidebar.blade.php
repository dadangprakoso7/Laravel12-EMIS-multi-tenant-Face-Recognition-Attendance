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
                            <a href="{{ route('pendidik.dashboard') }}">Home</a>
                        </li>
                        <li>
                            <a href="{{ route('pendidik.dashboard.lembaga') }}">Lembaga</a>
                        </li>
                    </ul>
                </div>
            </li>

            <li class="side-nav-title side-nav-item">Pendidik</li>
            <li class="side-nav-item">
                <a data-bs-toggle="collapse" href="#sidebarPendidik" aria-expanded="false"
                    aria-controls="sidebarPendidik" class="side-nav-link">
                    <i class="uil-users-alt"></i>
                    <span> Pendidik </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebarPendidik">
                    <ul class="side-nav-second-level">
                        <li>
                            <a href="{{ route('pendidik.profile') }}">Profil Pendidik</a>
                        </li>
                        <li>
                            <a href="{{ route('pendidik.gaji') }}">Riwayat Penggajian</a>
                        </li>
                        <li>
                            <a href="{{ route('pendidik.absen') }}">Riwayat Absensi</a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="side-nav-item">
                <a data-bs-toggle="collapse" href="#sidebarPendidikWalas" aria-expanded="false"
                    aria-controls="sidebarPendidikWalas" class="side-nav-link">
                    <i class="uil-users-alt"></i>
                    <span> Wali Kelas </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebarPendidikWalas">
                    <ul class="side-nav-second-level">
                        <li>
                            <a href="{{ route('walas.rombel') }}">Rombel</a>
                        </li>
                        <li>
                            <a href="{{ route('walas.santri') }}">Santri</a>
                        </li>
                        <li>
                            <a href="{{ route('walas.absenSantri') }}">Absensi Santri</a>
                        </li>
                        <li>
                            <a href="{{ route('walas.absenSantri.history') }}">Riwayat Absen Santri</a>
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

