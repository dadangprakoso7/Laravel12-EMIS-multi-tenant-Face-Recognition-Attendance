@php
    $santri = $row->first();
@endphp

<x-main.header></x-main.header>
<script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
<x-santri.sidebar></x-santri.sidebar>
<x-santri.topbar></x-santri.topbar>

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
@if ($santri->foto_santri)
    <div class="mb-3 text-center">
        <img src="{{ asset($santri->foto_santri) }}" alt="Foto santri" class="img-thumbnail" style="max-height: 200px;">
    </div>
@endif

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">Profil Santri</h4>

                <form id="pendidikForm" enctype="multipart/form-data" action="" method="POST">
                    @csrf

                    <div class="row g-2">
                        <div class="mb-3 col-md-6">
                            <label for="nspqInput" class="form-label">NSPQ</label>
                            <input type="text" class="form-control" id="nspqInput" name="nspq"
                                value="{{ $santri->nspq }}" readonly>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="nipInput" class="form-label">NIS</label>
                            <input type="text" class="form-control" id="nipInput" name="nis"
                                value="{{ $santri->nis }}" readonly>
                        </div>
                    </div>

                    <input type="hidden" name="rombel_id" id="x">

                    <div class="row g-2">
                        <div class="mb-3 col-md-6">
                            <label for="nama_santri" class="form-label">Nama santri</label>
                            <input type="text" class="form-control @error('nama_santri') is-invalid @enderror"
                                id="nama_santri" name="nama_santri" disabled
                                value="{{ old('nama_santri', $santri->nama_santri) }}">
                            @error('nama_santri')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="email_santri" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email_santri') is-invalid @enderror"
                                id="email_santri" name="email_santri" disabled
                                value="{{ old('email_santri', $santri->email_santri) }}">
                            @error('email_santri')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="mb-3 col-md-6">
                            <label for="telepon_santri" class="form-label">Telepon</label>
                            <input type="text" class="form-control @error('telepon_santri') is-invalid @enderror"
                                id="telepon_santri" name="telepon_santri" disabled
                                value="{{ old('telepon_santri', $santri->telepon_santri) }}">
                            @error('telepon_santri')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="tarif_spp" class="form-label">Tarif SPP</label>
                            <input type="number" class="form-control @error('tarif_spp') is-invalid @enderror"
                                id="tarif_spp" name="tarif_spp" disabled
                                value="{{ old('tarif_spp', $santri->tarif_spp) }}">
                            @error('tarif_spp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="rombelSelect" class="form-label">Rombongan Belajar</label>
                        <input type="text" class="form-control @error('tarif_spp') is-invalid @enderror"
                            id="nama_rombel" name="nama_rombel" disabled
                            value="{{ old('nama_rombel', $santri->nama_rombel) }}">
                        @error('nama_rombel')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<x-main.footer></x-main.footer>

<!-- Select2 CDN -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
