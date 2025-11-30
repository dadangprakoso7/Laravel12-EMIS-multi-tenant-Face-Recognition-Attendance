@php
    $pendidik = $row->first();
@endphp

<x-main.header></x-main.header>
<script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
<x-pendidik.sidebar></x-pendidik.sidebar>
<x-pendidik.topbar></x-pendidik.topbar>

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

<!-- Foto Lama -->
@if ($pendidik->foto_pendidik)
    <div class="mb-3 text-center">
        <img src="{{ asset($pendidik->foto_pendidik) }}" alt="Foto Pendidik" class="img-thumbnail"
            style="max-height: 200px;">
    </div>
@endif

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">Edit Pendidik</h4>

                <form id="pendidikForm" enctype="multipart/form-data" action="" method="POST">
                    @csrf

                    <div class="row g-2">
                        <div class="mb-3 col-md-6">
                            <label for="nspqInput" class="form-label">NSPQ</label>
                            <input type="text" class="form-control" id="nspqInput" name="nspq"
                                value="{{ $pendidik->nspq }}" disabled>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="nipInput" class="form-label">NIP</label>
                            <input type="text" class="form-control" id="nipInput" name="nip"
                                value="{{ $pendidik->nip }}" disabled>
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="mb-3 col-md-6">
                            <label for="nama_pendidik" class="form-label">Nama Pendidik</label>
                            <input disabled type="text"
                                class="form-control @error('nama_pendidik') is-invalid @enderror" id="nama_pendidik"
                                name="nama_pendidik" value="{{ old('nama_pendidik', $pendidik->nama_pendidik) }}">
                            @error('nama_pendidik')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="email_pendidik" class="form-label">Email</label>
                            <input disabled type="email"
                                class="form-control @error('email_pendidik') is-invalid @enderror" id="email_pendidik"
                                name="email_pendidik" value="{{ old('email_pendidik', $pendidik->email_pendidik) }}">
                            @error('email_pendidik')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="mb-3 col-md-6">
                            <label for="telepon_pendidik" class="form-label">Telepon</label>
                            <input disabled type="text"
                                class="form-control @error('telepon_pendidik') is-invalid @enderror"
                                id="telepon_pendidik" name="telepon_pendidik"
                                value="{{ old('telepon_pendidik', $pendidik->telepon_pendidik) }}">
                            @error('telepon_pendidik')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="upah_harian" class="form-label">Upah Harian</label>
                            <input disabled type="number"
                                class="form-control @error('upah_harian') is-invalid @enderror" id="upah_harian"
                                name="upah_harian" value="{{ old('upah_harian', $pendidik->upah_harian) }}">
                            @error('upah_harian')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="mb-3 col-md-6">
                            <label for="jabatan" class="form-label">Jabatan</label>
                            <input disabled type="text" class="form-control @error('jabatan') is-invalid @enderror"
                                id="jabatan" name="jabatan" value="{{ old('jabatan', $pendidik->jabatan) }}">
                            @error('jabatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="tunjangan_jabatan" class="form-label">Tunjangan Jabatan</label>
                            <input disabled type="number"
                                class="form-control @error('tunjangan_jabatan') is-invalid @enderror"
                                id="tunjangan_jabatan" name="tunjangan_jabatan"
                                value="{{ old('tunjangan_jabatan', $pendidik->tunjangan_jabatan) }}">
                            @error('tunjangan_jabatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Select2 CDN -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<x-main.footer></x-main.footer>
