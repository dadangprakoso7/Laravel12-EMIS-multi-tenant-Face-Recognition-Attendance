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
                <i class="fas fa-check-circle me-2"></i>
                {!! session('success') !!}
            </div>
        @endif

        {{-- Danger / Error --}}
        @if (session('danger'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                <i class="fas fa-times-circle me-2"></i>
                {!! session('danger') !!}
            </div>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-12 col-md-12 col-lg-12">
        <div class="card card-body border-light mb-4">
            <h5 class="mb-3">Tambah Data Gaji</h5>
            <form action="{{ route('admin.gaji.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="pendidik_id">Pendidik</label>
                            <select name="nip" id="pendidik_id" class="form-control" required>
                                <option value="">Pilih Pendidik</option>
                                @foreach ($pendidiks as $pendidik)
                                    <option value="{{ $pendidik->nip }}">{{ $pendidik->nama_pendidik }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="bonus">Bonus</label>
                            <input type="text" name="bonus" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="periode_id">Periode</label>
                            <select name="periode_id" id="periode_id" class="form-control" required>
                                <option value="">Pilih Periode</option>
                                @foreach ($periodes as $periode)
                                    <option value="{{ $periode->id }}">{{ $periode->bulan }} -
                                        {{ $periode->tahun }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Tambah Gaji</button>
                </div>
            </form>
        </div>
    </div>
</div>

<x-main.footer></x-main.footer>
