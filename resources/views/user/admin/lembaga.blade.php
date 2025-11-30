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
                <h4 class="header-title">
                    Tabel Lembaga
                    <a href="{{ route('admin.lembaga.create') }}" class="btn btn-sm btn-primary">Tambah Data</a>
                </h4>
                <p class="text-muted font-14">Semua Lembaga</p>
                <div class="tab-pane show active" id="buttons-table-preview">
                    <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>Nama Lembaga</th>
                                <th>NSPQ</th>
                                <th>Email</th>

                                <th>status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($rows as $row)
                                <tr>
                                    <td>{{ $row['name'] }}</td>
                                    <td>{{ $row['nspq'] }}</td>
                                    <td>{{ $row['email'] }}</td>
                                    <td>
                                        @if ($row['status'] == 'active')
                                            <span class="badge badge-success-lighten">Active</span>
                                        @elseif ($row['status'] == 'inactive')
                                            <span class="badge badge-danger-lighten">Inactive</span>
                                        @elseif ($row['status'] == 'unverified')
                                            <span class="badge badge-secondary-lighten">Unverified</span>
                                        @else
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('admin.lembaga.detail', ['id' => $row['id']]) }}"
                                                class="btn btn-sm btn-info">
                                                <i class="uil-eye"></i> Lihat dan Ubah
                                            </a>

                                            @if ($row['status'] == 'active')
                                                <form
                                                    action="{{ route('admin.lembaga.status.update', ['id' => $row['id']]) }}"
                                                    method="post" class="flex-fill">
                                                    @method('put')
                                                    @csrf
                                                    <button class="btn btn-sm btn-dark" type="submit" name="status"
                                                        value="inactive">
                                                        <i class="uil-layer-group-slash"></i> Non Aktifkan
                                                    </button>
                                                </form>
                                                <form
                                                    action="{{ route('admin.lembaga.destroy', ['id' => $row['id']]) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini? Aksi ini tidak dapat dibatalkan.');">
                                                    @method('delete')
                                                    @csrf
                                                    <button class="btn btn-sm btn-danger" type="submit" name="status"
                                                        value="deleted">
                                                        <i class="uil-trash-alt"></i> Hapus
                                                    </button>
                                                </form>
                                            @elseif ($row['status'] == 'inactive')
                                                <form
                                                    action="{{ route('admin.lembaga.status.update', ['id' => $row['id']]) }}"
                                                    method="post" class="flex-fill">
                                                    @method('put')
                                                    @csrf
                                                    <button class="btn btn-sm btn-primary" type="submit" name="status"
                                                        value="active">
                                                        <i class="uil-layer-group"></i> Aktifkan
                                                    </button>
                                                </form>
                                                <form
                                                    action="{{ route('admin.lembaga.destroy', ['id' => $row['id']]) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini? Aksi ini tidak dapat dibatalkan.');">
                                                    @method('delete')
                                                    @csrf
                                                    <button class="btn btn-sm btn-danger" type="submit" name="status"
                                                        value="deleted">
                                                        <i class="uil-trash-alt"></i> Hapus
                                                    </button>
                                                </form>
                                            @elseif ($row['status'] == 'unverified')
                                                <form
                                                    action="{{ route('admin.lembaga.status.update', ['id' => $row['id']]) }}"
                                                    method="post" class="flex-fill">
                                                    @method('put')
                                                    @csrf
                                                    <button class="btn btn-sm btn-success" type="submit" name="status"
                                                        value="active">
                                                        <i class="uil-check"></i> Verifikasi
                                                    </button>
                                                </form>
                                                <form
                                                    action="{{ route('admin.lembaga.destroy', ['id' => $row['id']]) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini? Aksi ini tidak dapat dibatalkan.');">
                                                    @method('delete')
                                                    @csrf
                                                    <button class="btn btn-sm btn-danger" type="submit" name="status"
                                                        value="deleted">
                                                        <i class="uil-times"></i> Tolak dan Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                N/A
                            @endforelse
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
