<x-main.header></x-main.header>
<x-pendidik.sidebar></x-pendidik.sidebar>
<x-pendidik.topbar></x-pendidik.topbar>
<!-- Peringatan -->
<!-- Alert Dinamis -->
<div class="row">
    <div class="col-md-12 col-lg-12">

        {{-- Success --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                <i class="dripicons-checkmark me-2"></i>
                {!! session('success') !!}
            </div>
        @endif

        {{-- Danger / Error --}}
        @if (session('danger'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                <i class="dripicons-wrong me-2"></i>
                {!! session('danger') !!}
            </div>
        @endif

        {{-- Warning --}}
        @if (session('warning'))
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                <i class="dripicons-warning me-2"></i>
                {!! session('warning') !!}
            </div>
        @endif

        {{-- Info --}}
        @if (session('info'))
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                <i class="dripicons-information me-2"></i>
                {!! session('info') !!}
            </div>
        @endif

    </div>
</div>
<!-- Alert Dinamis Selesai -->

<!-- Peringatan Selesai -->

<!-- start page main content -->
<div class="row">
    <div class="col-md-4 col-lg-4">
        <div class="card widget-flat bg-success text-white">
            <div class="card-body">
                <div class="float-end">
                    <i class="mdi mdi-account-multiple widget-icon text-white"></i>
                </div>
                <h5 class="text-muted fw-normal mt-0" title="Number of Customers">
                    <span class="text-white">Tahun Ajaran Aktif Terakhir</span>
                </h5>
                <h3 class="mt-3 mb-3">{{ $semester['tahun_ajaran'] }}</h3>
            </div>
            <!-- end card-body-->
        </div>
    </div>
    <div class="col-md-4 col-lg-4">
        <div class="card widget-flat bg-danger text-white">
            <div class="card-body">
                <div class="float-end">
                    <i class="mdi mdi-account-multiple widget-icon text-white"></i>
                </div>
                <h5 class="text-muted fw-normal mt-0" title="Number of Customers">
                    <span class="text-white">Semester</span>
                </h5>
                <h3 class="mt-3 mb-3">
                    @if ($semester['semester'] == '1')
                        Ganjil
                    @else
                        Genap
                    @endif

                </h3>
            </div>
            <!-- end card-body-->
        </div>
    </div>
    <div class="col-md-4 col-lg-4">
        <div class="card widget-flat bg-primary text-white">
            <div class="card-body">
                <div class="float-end">
                    <i class="mdi mdi-account-multiple widget-icon text-white"></i>
                </div>
                <h5 class="text-muted fw-normal mt-0" title="Number of Customers">
                    <span class="text-white">Periode Bulan Aktif Terakhir</span>
                </h5>
                <h3 class="mt-3 mb-3">
                    @php
                        $namaBulan = [
                            '1' => 'Januari',
                            '2' => 'Februari',
                            '3' => 'Maret',
                            '4' => 'April',
                            '5' => 'Mei',
                            '6' => 'Juni',
                            '7' => 'Juli',
                            '8' => 'Agustus',
                            '9' => 'September',
                            '10' => 'Oktober',
                            '11' => 'November',
                            '12' => 'Desember',
                        ];
                    @endphp

                    {{ $namaBulan[$periode['bulan']] }} / {{ $periode['tahun'] }}
                </h3>
            </div>
            <!-- end card-body-->
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-lg-12">
        <div class="card card-h-100">
            <div class="card-body">
                <h4 class="header-title mb-3">Kurikulum</h4>

                @forelse ($kurikulums as $kurikulum)
                    <div class="accordion" id="accordionKurikulum">
                        <!-- Start Kurikulum Poin -->
                        <div class="card mb-0">
                            <div class="card-header" id="headingKurikulum-">
                                <h5 class="m-0">
                                    <a class="custom-accordion-title d-block pt-2 pb-2" data-bs-toggle="collapse"
                                        href="#collapseKurikulum-{{ $loop->iteration }}" aria-expanded="false"
                                        aria-controls="collapseKurikulum-{{ $loop->iteration }}">
                                        {{ $kurikulum['nama_kurikulum'] }}
                                    </a>
                                </h5>
                            </div>

                            <div id="collapseKurikulum-{{ $loop->iteration }}" class="collapse"
                                aria-labelledby="headingKurikulum-{{ $loop->iteration }}"
                                data-bs-parent="#accordionKurikulum">
                                <div class="card-body">
                                    {{ $kurikulum['deskripsi'] }}
                                </div>
                            </div>
                        </div>
                        <!-- End Kurikulum Poin -->
                    </div>
                @empty
                    - Tidak ada Kurikulum -
                @endforelse
                <!-- end tab-content-->
            </div>
            <!-- end card-body-->
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-lg-12">
        <div class="alert alert-primary" role="alert">
            <h4 class="alert-heading">
                Jumlah Lembaga Pendidikan Qur'an (LPQ)
            </h4>
            <p>{{ $lembaga }}</p>
        </div>

        <div class="alert alert-success" role="alert">
            <h4 class="alert-heading">Jumlah Semua Pendidik</h4>
            <p>{{ $pendidik }}</p>
        </div>

        <div class="alert alert-success" role="alert">
            <h4 class="alert-heading">Jumlah Semua Santri</h4>
            <p>{{ $santri }}</p>
        </div>
    </div>
</div>
<!-- end page main content -->
<x-main.footer></x-main.footer>
