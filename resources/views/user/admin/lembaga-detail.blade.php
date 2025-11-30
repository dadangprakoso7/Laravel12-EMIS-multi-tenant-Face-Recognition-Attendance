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
                <h4 class="header-title">Tambah Lembaga Baru</h4>

                <form action="{{ route('admin.lembaga.update', $lembaga[0]->id) }}" method="post">
                    @csrf
                    @method('PUT')

                    <div class="row g-2">
                        <div class="mb-3 col-md-6">
                            <label for="nspqInput" class="form-label">Nomer Statistik Pendidikan Qur'an (NSPQ)</label>
                            <input type="text" class="form-control" id="nspqInput" placeholder="NSPQ"
                                value="{{ old('nspq', $lembaga[0]->nspq ?? '') }}" pattern="\d{12}"
                                title="NSPQ harus berupa 12 digit angka." inputmode="numeric" maxlength="12" disabled
                                oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                            <input type="hidden" name="nspq" value="{{ old('nspq', $lembaga[0]->nspq ?? '') }}">
                            @error('nspq')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3 col-md-6">
                            <label for="emailInput" class="form-label">Email</label>
                            <input type="email" class="form-control" id="emailInput" placeholder="Email"
                                value="{{ old('email', $lembaga[0]->email ?? '') }}" disabled />
                            <input type="hidden" name="email" value="{{ old('email', $lembaga[0]->email ?? '') }}">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="mb-3 col-md-6">
                            <label for="nameInput" class="form-label">Nama Lembaga</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                id="nameInput" placeholder="Nama Lembaga"
                                value="{{ old('name', $lembaga[0]->name ?? '') }}" name="name" required />
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3 col-md-6">
                            <label for="teleponInput" class="form-label">Nomer Telepon</label>
                            <input type="text" class="form-control @error('telepon') is-invalid @enderror"
                                id="teleponInput" placeholder="Telepon. Format (08xxxx atau 628xxxx)"
                                value="{{ old('telepon', $lembaga[0]->telepon ?? '') }}" name="telepon"
                                pattern="^(08|628)\d{8,11}$"
                                title="Masukkan nomor telepon dengan format 08xxxxxx atau 628xxxxxx." inputmode="tel"
                                maxlength="15" />
                            @error('telepon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="alamatInput" class="form-label">Alamat</label>
                        <input type="text" class="form-control @error('alamat') is-invalid @enderror"
                            id="alamatInput" placeholder="1234 Main St"
                            value="{{ old('alamat', $lembaga[0]->alamat ?? '') }}" name="alamat" />
                        @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="statusInput" class="form-label">Status</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror"
                            id="statusInput" aria-label="Floating label select example" required>
                            <option value=""
                                {{ old('status', $lembaga[0]->status ?? '') == '' ? 'selected' : '' }}>
                                Open this select menu</option>
                            <option value="active"
                                {{ old('status', $lembaga[0]->status ?? '') == 'active' ? 'selected' : '' }}>Active
                            </option>
                            <option value="inactive"
                                {{ old('status', $lembaga[0]->status ?? '') == 'inactive' ? 'selected' : '' }}>Inactive
                            </option>
                            <option value="unverified"
                                {{ old('status', $lembaga[0]->status ?? '') == 'unverified' ? 'selected' : '' }}>
                                Unverified
                            </option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button class="btn btn-primary" type="submit">
                        Simpan Perubahan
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
