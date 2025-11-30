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
                            <a href="{{ route('dashboard') }}">Home</a>
                        </li>

                        @if (Auth::check() && Auth::user()->role === 'lpq')
                            <li>
                                <a href="{{ route('dashboard.lembaga') }}">Lembaga</a>
                            </li>
                        @endif
                    </ul>
                </div>
            </li>

            <li class="side-nav-title side-nav-item">Apps</li>
            @if (Auth::check() && Auth::user()->role === 'admin')
                <li class="side-nav-item">
                    <a data-bs-toggle="collapse" href="#sidebarAdmin" aria-expanded="false" aria-controls="sidebarAdmin"
                        class="side-nav-link">
                        <i class="uil-database"></i>
                        <span> Master Data </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarAdmin">
                        <ul class="side-nav-second-level">
                            <li>
                                <a href="{{ route('admin.lembaga') }}">Lembaga</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.kurikulum') }}">Kurikulum</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.semester') }}">Tahun Ajaran</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.periode') }}">Periode Bulan</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.pendidik') }}">Semua Pendidik</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.santri') }}">Semua Santri</a>
                            </li>
                        </ul>
                    </div>
                </li>
            @endif

            @if (Auth::check() && Auth::user()->role === 'lpq')
                <li class="side-nav-item">
                    <a data-bs-toggle="collapse" href="#sidebarLembaga" aria-expanded="false"
                        aria-controls="sidebarLembaga" class="side-nav-link">
                        <i class="uil-store"></i>
                        <span> Lembaga </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarLembaga">
                        <ul class="side-nav-second-level">
                            <li>
                                <a href="{{ route('admin.pendidik') }}">Pendidik</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.santri') }}">Santri</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.sesiPembelajaran') }}">Sesi Pembelajaran</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.rombel') }}">Rombongan Belajar</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="side-nav-item">
                    <a data-bs-toggle="collapse" href="#sidebarAbsen" aria-expanded="false" aria-controls="sidebarAbsen"
                        class="side-nav-link">
                        <i class="uil-envelope"></i>
                        <span> Absen </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarAbsen">
                        <ul class="side-nav-second-level">
                            <li>
                                <a href="{{ route('admin.absen.pendidik') }}">Absen Pendidik</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.absen.santri') }}">Absen Santri</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.absen.face') }}">Absen Face-Recognition</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.absen.pendidik.history') }}">Riwayat Absen Pendidik</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.absen.santri.history') }}">Riwayat Absen Santri</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="side-nav-item">
                    <a data-bs-toggle="collapse" href="#sidebarKeuangan" aria-expanded="false"
                        aria-controls="sidebarKeuangan" class="side-nav-link">
                        <i class="uil-money-bill"></i>
                        <span> Keuangan </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarKeuangan">
                        <ul class="side-nav-second-level">
                            <li>
                                <a href="{{ route('admin.gaji') }}">Gaji Pendidik</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.spp') }}">Spp Santri</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.keuangan') }}">Keuangan</a>
                            </li>
                        </ul>
                    </div>
                </li>
            @endif
        </ul>

        <!-- End Sidebar -->

        <div class="clearfix"></div>
    </div>
    <!-- Sidebar -left -->
</div>
<!-- Left Sidebar End -->

