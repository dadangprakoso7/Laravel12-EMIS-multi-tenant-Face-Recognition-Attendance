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

<div class="row justify-content-center">
    <div class="col-12 col-md-10 col-lg-8">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Export Gaji Pendidik
                </h4>
                <form action="{{ route('admin.gaji.export') }}" method="GET">
                    <div class="mb-3">
                        <label for="periode_id" class="form-label">Pilih Periode</label>
                        <div class="row">
                            <div class="col-md-8">
                                <select name="periode_id" class="form-control" required>
                                    <option value="">-- Semua Periode --</option>
                                    @foreach ($periodes as $p)
                                        <option value="{{ $p->id }}">{{ $p->tahun }} /
                                            {{ $p->bulan }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button class="btn btn-success">Export Excel</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- start page main content -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Tabel Gaji Pendidik
                    <a href="{{ Route('admin.gaji.create') }}" class="btn btn-sm btn-primary">Tambah Data</a>
                </h4>
                <p class="text-muted font-14">
                    Semua Gaji Pendidik
                </p>
                <div class="tab-pane show active" id="buttons-table-preview">
                    <table id="datatable-buttons" class="table-striped dt-responsive nowrap table w-100">
                        <thead>
                            <tr>
                                <th class="border-0">NIP</th>
                                <th class="border-0">Nama Pendidik</th>
                                <th class="border-0">Periode</th>
                                <th class="border-0">Tanggal Gaji</th>
                                <th class="border-0">Bisaroh</th>
                                <th class="border-0">Tunjangan Jabatan</th>
                                <th class="border-0">Bonus / Denda</th>
                                <th class="border-0">Total Gaji</th>
                                <th class="border-0">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($rows as $index => $row)
                                <tr>
                                    <td>{{ $row->nip }}</td>
                                    <td>{{ $row->nama_pendidik }}</td>
                                    <td>{{ $row->bulan }} - {{ $row->tahun }}</td>
                                    <td>{{ $row->tanggal_gaji }}</td>
                                    <td>Rp {{ number_format($row->bisaroh, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($row->tunjangan_jabatan, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($row->bonus, 0, ',', '.') }}</td>

                                    <td>Rp {{ number_format($row->total, 0, ',', '.') }}</td>
                                    <td>
                                        <form action="{{ route('admin.gaji.destroy', $row->id) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus data gaji ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- end card body-->
        </div>
        <!-- end card -->
    </div>
    <!-- end col-->
</div>
<!-- end row-->

<x-main.footer></x-main.footer>
