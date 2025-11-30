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
                <h4 class="header-title">
                    Tabel Periode
                    <a href="{{ route('admin.periode.create') }}" class="btn btn-sm btn-primary">Tambah Data</a>
                </h4>
                <p class="text-muted font-14">Semua periode</p>
                <div class="tab-pane show active" id="buttons-table-preview">
                    <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>Nama Periode</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @php
                                $bulan = [
                                    '1' => 'Januari',
                                    '2' => 'Februari',
                                    '3' => 'Maret',
                                    '4' => 'April',
                                    '5' => 'Mei',
                                    '6' => 'Juni',
                                    '7' => 'Juli',
                                    '8' => 'Agustus',
                                    '9' => 'September',
                                    '10' => 'Oktober',
                                    '11' => 'November',
                                    '12' => 'Desember',
                                ];
                            @endphp
                            @forelse($rows as $row)
                                <tr>
                                    <td>{{ $row['tahun'] }} - {{ $bulan[$row['bulan']] }}</td>
                                    <td>
                                        @if ($row['status'] == 'on-going')
                                            <span class="badge badge-success-lighten">On Going</span>
                                        @elseif ($row['status'] == 'ended')
                                            <span class="badge badge-primary-lighten">ended</span>
                                        @elseif ($row['status'] == 'draft')
                                            <span class="badge badge-danger-lighten">Draft</span>
                                        @else
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            @if ($row['status'] == 'draft')
                                                <form action="{{ route('admin.periode.update', ['id' => $row['id']]) }}"
                                                    method="post" class="flex-fill">
                                                    @method('put')
                                                    @csrf
                                                    <button class="btn btn-sm btn-dark" type="submit" name="status"
                                                        value="on-going">
                                                        <i class="uil-layer-group-slash"></i> Jalankan
                                                    </button>
                                                </form>
                                                <form
                                                    action="{{ route('admin.periode.destroy', ['id' => $row['id']]) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini? Aksi ini tidak dapat dibatalkan.');">
                                                    @method('delete')
                                                    @csrf
                                                    <button class="btn btn-sm btn-danger" type="submit" name="status"
                                                        value="deleted">
                                                        <i class="uil-trash-alt"></i> Hapus
                                                    </button>
                                                </form>
                                            @elseif ($row['status'] == 'on-going')
                                                <form action="{{ route('admin.periode.update', ['id' => $row['id']]) }}"
                                                    method="post" class="flex-fill">
                                                    @method('put')
                                                    @csrf
                                                    <button class="btn btn-sm btn-primary" type="submit" name="status"
                                                        value="completed">
                                                        <i class="uil-layer-group"></i> Akhiri
                                                    </button>
                                                </form>
                                            @else
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">Tidak ada data periode.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<x-main.footer></x-main.footer>
