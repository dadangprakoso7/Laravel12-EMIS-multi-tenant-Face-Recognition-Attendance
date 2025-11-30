<x-main.header></x-main.header>
<x-main.sidebar></x-main.sidebar>
<x-main.topbar></x-main.topbar>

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
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">Tambah Periode Baru</h4>

                <form action="{{ route('admin.periode.store') }}" method="post">
                    @csrf
                    <div class="row g-2">
                        <div class="mb-3 col-md-6">
                            <label for="bulanInput" class="form-label">Bulan</label>
                            <select name="bulan" class="form-select @error('bulan') is-invalid @enderror"
                                id="bulanInput" aria-label="Bulan" required>
                                <option value="" selected>Pilih Bulan</option>
                                <option value="1" {{ old('bulan') == '1' ? 'selected' : '' }}>Januari</option>
                                <option value="2" {{ old('bulan') == '2' ? 'selected' : '' }}>Februari</option>
                                <option value="3" {{ old('bulan') == '3' ? 'selected' : '' }}>Maret</option>
                                <option value="4" {{ old('bulan') == '4' ? 'selected' : '' }}>April</option>
                                <option value="5" {{ old('bulan') == '5' ? 'selected' : '' }}>Mei</option>
                                <option value="6" {{ old('bulan') == '6' ? 'selected' : '' }}>Juni</option>
                                <option value="7" {{ old('bulan') == '7' ? 'selected' : '' }}>Juli</option>
                                <option value="8" {{ old('bulan') == '8' ? 'selected' : '' }}>Agustus</option>
                                <option value="9" {{ old('bulan') == '9' ? 'selected' : '' }}>September</option>
                                <option value="10" {{ old('bulan') == '10' ? 'selected' : '' }}>Oktober</option>
                                <option value="11" {{ old('bulan') == '11' ? 'selected' : '' }}>November</option>
                                <option value="12" {{ old('bulan') == '12' ? 'selected' : '' }}>Desember</option>
                            </select>
                            @error('bulan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3 col-md-6">
                            <label for="tahunInput" class="form-label">Tahun</label>
                            <input type="number" class="form-control @error('tahun') is-invalid @enderror"
                                id="tahunInput" placeholder="Tahun" value="{{ old('tahun', date('Y')) }}"
                                name="tahun" required min="2000" max="2100" />
                            @error('tahun')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="statusInput" class="form-label">Status</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror"
                            id="statusInput" aria-label="Status" required>
                            <option value="" selected>Open this select menu</option>
                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>

                        </select>
                        @error('status')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <button class="btn btn-primary" type="submit">
                        Tambahkan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<x-main.footer></x-main.footer>
