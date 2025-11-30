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
                <h4 class="header-title">Tambah Kurikulum Baru</h4>

                <form action="{{ route('admin.kurikulum.store') }}" method="post">
                    @csrf
                    <div class="row g-2">
                        <div class="mb-3 col-md-6">
                            <label for="nameInput" class="form-label">Nama Kurikulum</label>
                            <input type="text" class="form-control @error('nama_kurikulum') is-invalid @enderror"
                                id="nameInput" placeholder="Nama Kurikulum" value="{{ old('nama_kurikulum') }}"
                                name="nama_kurikulum" required />
                            @error('nama_kurikulum')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="alamatInput" class="form-label">Deskripsi Kurikulum</label>
                        <input type="text" class="form-control @error('deskripsi') is-invalid @enderror"
                            id="alamatInput" placeholder="1234 Main St" value="{{ old('deskripsi') }}" name="deskripsi"
                            required />
                        @error('deskripsi')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="statusInput" class="form-label">Status</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror"
                            id="statusInput" aria-label="Floating label select example" required>
                            <option value="" selected>Open this select menu</option>
                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive
                            </option>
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
            <!-- end card-body -->
        </div>
        <!-- end card-->
    </div>
    <!-- end col -->
</div>
<!-- end row -->
<x-main.footer></x-main.footer>
