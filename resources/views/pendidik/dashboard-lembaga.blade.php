<x-main.header></x-main.header>
<x-pendidik.sidebar></x-pendidik.sidebar>
<x-pendidik.topbar></x-pendidik.topbar>
<!-- Alert Dinamis (sama seperti di atas) -->

<!-- start page main content -->
<div class="row">
    <div class="col-md-12 col-lg-12">
        <div class="alert alert-primary" role="alert">
            <h4 class="alert-heading"> {{ $lembaga['name'] }}</h4>
            <p>{{ $lembaga['nspq'] }}</p>
        </div>

        <div class="alert alert-success" role="alert">
            <h4 class="alert-heading">Jumlah Pendidik</h4>
            <p>{{ $pendidik }}</p>
        </div>

        <div class="alert alert-success" role="alert">
            <h4 class="alert-heading">Jumlah Santri</h4>
            <p>{{ $santri }}</p>
        </div>
    </div>
    <div class="col-md-6 col-lg-6">
        <div class="alert alert-info" role="alert">
            <h4 class="alert-heading">Jumlah Sesi Pembelajaran</h4>
            <p>{{ $sesiPembelajaran }}</p>
        </div>
    </div>
    <div class="col-md-6 col-lg-6">
        <div class="alert alert-warning" role="alert">
            <h4 class="alert-heading">
                Jumlah Rombongan Belajar (Rombel)
            </h4>
            <p>{{ $rombel }}</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">Data Lembaga</h4>
                <p class="text-muted font-14">
                    Informasi Terkait Lembaga Pendidikan
                </p>

                <form>
                    <div class="row g-2">
                        <div class="mb-3 col-md-6">
                            <label for="inputEmail4" class="form-label">Nomer Statistik Pendidikan Qur'an (NSPQ)</label>
                            <input type="text" class="form-control" id="inputEmail4" placeholder="NSPQ"
                                value="{{ $lembaga['nspq'] }}" disabled required />
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="inputPassword4" class="form-label">Email</label>
                            <input type="email" class="form-control" id="inputPassword4" placeholder="Email"
                                value="{{ $lembaga['email'] }}" disabled required />
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="mb-3 col-md-6">
                            <label for="inputEmail4" class="form-label">Nama Lembaga</label>
                            <input type="text" class="form-control" id="inputEmail4" placeholder="Nama Lembaga"
                                value="{{ $lembaga['name'] }}" disabled />
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="inputPassword4" class="form-label">Nomer Telepon</label>
                            <input type="text" class="form-control" id="inputPassword4"
                                placeholder="Telepon. Format (08xxxx atau 628xxxx)" value="{{ $lembaga['telepon'] }}"
                                disabled />
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="inputAddress" class="form-label">Alamat</label>
                        <input type="text" class="form-control" id="inputAddress" placeholder="1234 Main St"
                            value="{{ $lembaga['alamat'] }}" disabled />
                    </div>

                    <div class="mb-3">
                        <label for="inputAddress" class="form-label">Status</label>
                        @if ($lembaga['status'] == 'active')
                            <small class="badge badge-success-lighten">Active</small>
                        @elseif($lembaga['status'] == 'inactive')
                            <small class="badge badge-info-lighten">inactive</small>
                        @else
                            <small class="badge badge-danger-lighten">Unverified</small>
                        @endif
                    </div>

                </form>
            </div>
            <!-- end card-body -->
        </div>
        <!-- end card-->
    </div>
    <!-- end col -->
</div>
<!-- end row -->

<!-- end page main content -->

<x-main.footer></x-main.footer>
