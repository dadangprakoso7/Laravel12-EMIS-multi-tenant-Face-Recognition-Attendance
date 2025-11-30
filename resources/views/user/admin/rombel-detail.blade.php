<x-main.header></x-main.header>
<x-main.sidebar></x-main.sidebar>
<x-main.topbar></x-main.topbar>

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

<!-- start page main content -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">Edit Rombel</h4>

                <form action="{{ route('admin.rombel.update', $row[0]->id) }}" method="post">
                    @csrf
                    @method('PUT')
                    <div class="row g-2">
                        <div class="mb-3 col-md-6">
                            <label for="nameInput" class="form-label">Nama Rombel</label>
                            <input type="text" class="form-control @error('nama_rombel') is-invalid @enderror"
                                id="nameInput" placeholder="Nama Rombel"
                                value="{{ old('nama_rombel', $row[0]->nama_rombel) }}" name="nama_rombel" required />
                            @error('nama_rombel')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3 col-md-6">
                            <label for="waliKelas" class="form-label">Wali Kelas</label>
                            <select name="nip" id="waliKelas"
                                class="form-control @error('nip') is-invalid @enderror">
                                @forelse($pendidiks as $pendidik)
                                    <option value="{{ $pendidik['nip'] }}"
                                        {{ $row[0]->nip == $pendidik['nip'] ? 'selected' : '' }}>
                                        {{ $pendidik['nama_pendidik'] }}
                                    </option>
                                @empty
                                    <option value="">Tidak ada data pendidik</option>
                                @endforelse
                            </select>
                            @error('nip')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="mb-3 col-md-6">
                            <label for="sesiPembelajaran" class="form-label">Sesi Pembelajaran</label>
                            <select name="sesi_pembelajaran_id" id="sesiPembelajaran"
                                class="form-control @error('sesi_pembelajaran_id') is-invalid @enderror">
                                @forelse($sesis as $sesi)
                                    <option value="{{ $sesi['id'] }}"
                                        {{ $row[0]->sesi_pembelajaran_id == $sesi['id'] ? 'selected' : '' }}>
                                        {{ $sesi['nama_sesi'] }}
                                    </option>
                                @empty
                                    <option value="">Tidak ada data sesi</option>
                                @endforelse
                            </select>
                            @error('sesi_pembelajaran_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3 col-md-6">
                            <label for="kurikulum" class="form-label">Kurikulum</label>
                            <select name="kurikulum_id" id="kurikulum"
                                class="form-control @error('kurikulum_id') is-invalid @enderror">
                                @forelse($kurikulums as $kurikulum)
                                    <option value="{{ $kurikulum['id'] }}"
                                        {{ $row[0]->kurikulum_id == $kurikulum['id'] ? 'selected' : '' }}>
                                        {{ $kurikulum['nama_kurikulum'] }}
                                    </option>
                                @empty
                                    <option value="">Tidak ada data kurikulum</option>
                                @endforelse
                            </select>
                            @error('kurikulum_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="mb-3 col-md-12">
                            <label for="deskripsi" class="form-label">Deskripsi Rombel</label>
                            <input type="text" class="form-control @error('deskripsi') is-invalid @enderror"
                                id="deskripsi" placeholder="Deskripsi Rombel"
                                value="{{ old('deskripsi', $row[0]->deskripsi) }}" name="deskripsi" required />
                            @error('deskripsi')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="statusInput" class="form-label">Status</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror"
                            id="statusInput" required>
                            <option value="active" {{ $row[0]->status == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ $row[0]->status == 'inactive' ? 'selected' : '' }}>Inactive
                            </option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <button class="btn btn-primary" type="submit">
                        Perbarui Data
                    </button>
                </form>
            </div>
            <!-- end card-body -->
        </div>
        <!-- end card-->
    </div>
    <!-- end col -->
</div>
<!-- end row -->
<x-main.footer></x-main.footer>
