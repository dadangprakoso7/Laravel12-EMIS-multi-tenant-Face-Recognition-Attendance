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
    <div class="col-12 col-md-10 col-lg-6">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Tambah Transaksi Baru
                </h4>
                <form id="userForm" novalidate action="{{ route('admin.keuangan.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 col-12">

                            <div class="form-group mb-3">
                                <label for="tipe">Tipe Transaksi</label>
                                <select class="form-control" name="tipe" id="">
                                    <option value="pemasukan">Pemasukan</option>
                                    <option value="pengeluaran">Pengeluaran</option>
                                </select>
                                @error('tipe')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="nominal">Nominal</label>
                                <input type="number" class="form-control" name="nominal" value="{{ old('nominal') }}"
                                    required>
                                @error('nominal')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="col-md-6 col-12">
                            <div class="form-group mb-3">
                                <label for="tanggal_transaksi">Tanggal Transaksi</label>
                                <input type="date" class="form-control" name="tanggal_transaksi"
                                    value="{{ old('tanggal_transaksi') }}" required>
                                @error('tanggal_transaksi')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="deskripsi">Keterangan transaksi</label>
                                <input type="text" class="form-control" name="deskripsi"
                                    value="{{ old('deskripsi') }}" required>
                                @error('deskripsi')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <div class="form-group d-flex justify-content-end">
                                    <button type="submit" class="w-100  btn btn-primary">Tambahkan Transaksi</button>
                                </div>
                            </div>

                        </div>

                    </div>

                </form>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-10 col-lg-6">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Export Transaksi Keuangan
                </h4>
                <form action="{{ route('admin.keuangan.export') }}" method="GET">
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
                    Tabel Transaksi Keuangan
                    <span class="badge bg-success"> SALDO AKHIR =
                        Rp {{ number_format($saldoAkhir, 0, ',', '.') }}
                    </span>
                </h4>
                <p class="text-muted font-14">
                    Semua Transaksi
                </p>
                <div class="tab-pane show active" id="buttons-table-preview">
                    <table id="datatable-buttons" class="table-striped dt-responsive nowrap table w-100">
                        <thead>
                            <tr>
                                <th>Tanggal Transaksi</th>

                                <th>Keterangan</th>
                                <th>Pemasukan</th>
                                <th>Pengeluaran</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($rows as $index => $row)
                                <tr>
                                    <td>{{ $row['tanggal_transaksi'] }}</td>
                                    <td>{{ $row['deskripsi'] }}</td>
                                    <td>{{ $row['pemasukan'] }}</td>
                                    <td>{{ $row['pengeluaran'] }}</td>
                                    <td>{{ $row['deskripsi'] }}</td>
                                    <td>
                                        @if (!$row['jenis_transaksi'])
                                            <form action="{{ route('admin.keuangan.destroy', $row->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus data gaji ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </form>
                                        @elseif ($row['jenis_transaksi'] == 'spp')
                                            Hapus dari tabel Spp
                                        @elseif ($row['jenis_transaksi'] == 'gaji')
                                            Hapus dari tabel Gaji
                                        @else
                                        @endif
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
