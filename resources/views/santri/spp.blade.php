<x-main.header></x-main.header>
<x-santri.sidebar></x-santri.sidebar>
<x-santri.topbar></x-santri.topbar>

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

<!-- start page main content -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">
                    Tabel Pembayaran SPP Santri
                </h4>
                <p class="text-muted font-14">
                    Semua Transaksi SPP
                </p>
                <div class="tab-pane show active" id="buttons-table-preview">
                    <table id="datatable-buttons" class="table-striped dt-responsive nowrap table w-100">
                        <thead>
                            <tr>
                                <th class="border-0">NIS</th>
                                <th class="border-0">Nama Santri</th>
                                <th class="border-0">Periode</th>
                                <th class="border-0">Tanggal Bayar</th>
                                <th class="border-0">Nominal</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($rows as $index => $row)
                                <tr>
                                    <td>{{ $row->nis }}</td>
                                    <td>{{ $row->nama_santri }}</td>
                                    <td>{{ $row->bulan }} - {{ $row->tahun }}</td>
                                    <td>{{ $row->tanggal_bayar }}</td>

                                    <td>Rp {{ number_format($row->total, 0, ',', '.') }}</td>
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
