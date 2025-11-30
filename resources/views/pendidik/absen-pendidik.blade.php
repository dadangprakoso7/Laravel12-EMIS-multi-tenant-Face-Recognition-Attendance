<x-main.header></x-main.header>
<x-pendidik.sidebar></x-pendidik.sidebar>
<x-pendidik.topbar></x-pendidik.topbar>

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
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white">
                <h4 class="card-title mb-0">Absen Pendidik</h4>
            </div>
            <div class="card-body">

                <form method="GET" action="{{ Route('pendidik.absen') }}" id="search-form">

                    <div class="row g-3">
                        <div class="col-md-5">
                            <label for="tanggal_absensi" class="form-label">Tanggal Absensi</label>
                            <input type="date" name="tanggal_absensi" class="form-control"
                                value="{{ $searchParams['tanggal_absensi'] }}">
                        </div>
                        <div class="col-md-5">
                            <label for="sesi_pembelajaran_id" class="form-label">Sesi Pembelajaran</label>
                            <select name="sesi_pembelajaran_id" class="form-select">
                                @foreach ($sesis as $sesi)
                                    <option value="{{ $sesi->id }}"
                                        {{ $searchParams['sesi_pembelajaran_id'] == $sesi->id ? 'selected' : '' }}>
                                        {{ $sesi->nama_sesi }} ({{ $sesi->jam_mulai }} -
                                        {{ $sesi->jam_selesai }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-1"></i> Cari
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Informasi Sesi -->
                @if ($sesiCek)
                    <div class="alert alert-info mt-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Sesi Terpilih:</strong> {{ $sesiCek->nama_sesi }} |
                                {{ \Carbon\Carbon::parse($sesiCek->jam_mulai)->format('H:i') }} -
                                {{ \Carbon\Carbon::parse($sesiCek->jam_selesai)->format('H:i') }}
                            </div>
                            <div id="session-status">
                                @php
                                    $now = now();
                                    $tanggalSesi = $searchParams['tanggal_absensi'];
                                    $jamMulai = \Carbon\Carbon::parse($tanggalSesi . ' ' . $sesiCek->jam_mulai);
                                    $jamSelesai = \Carbon\Carbon::parse($tanggalSesi . ' ' . $sesiCek->jam_selesai);

                                    if ($now < $jamMulai) {
                                        $statusText = '<span class="badge bg-secondary">Belum dimulai</span>';
                                    } elseif ($now >= $jamMulai && $now <= $jamSelesai) {
                                        $diffMins = $jamSelesai->diffInMinutes($now);
                                        $statusText =
                                            '<span class="badge bg-success">Sedang berlangsung (berakhir dalam ' .
                                            $diffMins .
                                            ' menit)</span>';
                                    } else {
                                        $statusText = '<span class="badge bg-danger">Sesi telah berakhir</span>';
                                    }
                                @endphp
                                {!! $statusText !!}
                            </div>
                        </div>
                    </div>
                @endif

                <div class="tab-pane show active" id="buttons-table-preview">
                    <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>NIP</th>
                                <th>Masuk</th>
                                <th>Pulang</th>
                                <th>Status</th>
                                <th>Aksi</th>

                            </tr>
                        </thead>

                        <tbody>
                            @php
                                $now = now();
                                $tanggalSesi = $searchParams['tanggal_absensi'];
                            @endphp

                            @foreach ($rows as $row)
                                @php
                                    $jamMulai = $sesiCek
                                        ? \Carbon\Carbon::parse($tanggalSesi . ' ' . $sesiCek->jam_mulai)
                                        : null;
                                    $jamSelesai = $sesiCek
                                        ? \Carbon\Carbon::parse($tanggalSesi . ' ' . $sesiCek->jam_selesai)
                                        : null;

                                    $inSession = $sesiCek && $now->between($jamMulai, $jamSelesai);

                                    // Tentukan state absen
                                    $state = 'belum_absen';
                                    if ($row->absensi_id) {
                                        if ($row->status === 'h') {
                                            if ($row->absen_masuk && !$row->absen_pulang) {
                                                $state = 'masuk';
                                            } elseif ($row->absen_masuk && $row->absen_pulang) {
                                                $state = 'pulang';
                                            }
                                        } else {
                                            $state = 'non_hadir'; // sakit atau izin
                                        }
                                    }
                                @endphp
                                <tr>
                                    <td>{{ $row->nama_pendidik }}</td>
                                    <td>{{ $row->nip }}</td>
                                    <td>
                                        @if ($row->absen_masuk)
                                            {{ \Carbon\Carbon::parse($row->absen_masuk)->format('H:i:s') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if ($row->absen_pulang)
                                            {{ \Carbon\Carbon::parse($row->absen_pulang)->format('H:i:s') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if ($row->absensi_id)
                                            @if ($row->status === 'h')
                                                <span class="badge bg-success">Hadir</span>
                                            @elseif($row->status === 's')
                                                <span class="badge bg-warning">Sakit</span>
                                            @elseif($row->status === 'i')
                                                <span class="badge bg-info">Izin</span>
                                            @endif
                                        @else
                                            <span class="text-muted">Belum absen</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            @if ($sesiCek)
                                                @if ($inSession)
                                                    @switch($state)
                                                        @case('belum_absen')
                                                            <form method="post"
                                                                action="{{ Route('admin.absen.pendidik.store') }}">
                                                                @csrf
                                                                <input type="hidden" name="pendidik_id"
                                                                    value="{{ $row->pendidik_id }}">
                                                                <input type="hidden" name="sesi_id"
                                                                    value="{{ $sesiCek->id }}">
                                                                <input type="hidden" name="tanggal_absensi"
                                                                    value="{{ $tanggalSesi }}">
                                                                <button name="jenis" value="masuk" type="submit"
                                                                    class="btn btn-sm btn-success">
                                                                    Masuk
                                                                </button>
                                                            </form>

                                                            <form method="post"
                                                                action="{{ Route('admin.absen.pendidik.store') }}">
                                                                @csrf
                                                                <input type="hidden" name="pendidik_id"
                                                                    value="{{ $row->pendidik_id }}">
                                                                <input type="hidden" name="sesi_id"
                                                                    value="{{ $sesiCek->id }}">
                                                                <input type="hidden" name="tanggal_absensi"
                                                                    value="{{ $tanggalSesi }}">
                                                                <button name="jenis" value="sakit" type="submit"
                                                                    class="btn btn-sm btn-warning">
                                                                    Sakit
                                                                </button>
                                                            </form>

                                                            <form method="post"
                                                                action="{{ Route('admin.absen.pendidik.store') }}">
                                                                @csrf
                                                                <input type="hidden" name="pendidik_id"
                                                                    value="{{ $row->pendidik_id }}">
                                                                <input type="hidden" name="sesi_id"
                                                                    value="{{ $sesiCek->id }}">
                                                                <input type="hidden" name="tanggal_absensi"
                                                                    value="{{ $tanggalSesi }}">
                                                                <button name="jenis" value="izin" type="submit"
                                                                    class="btn btn-sm btn-info">
                                                                    Izin
                                                                </button>
                                                            </form>
                                                        @break

                                                        @case('masuk')
                                                            <form method="post"
                                                                action="{{ Route('admin.absen.pendidik.update', $id = $row->absensi_id) }}">
                                                                @method('put')
                                                                @csrf
                                                                <button name="jenis" value="pulang" type="submit"
                                                                    class="btn btn-sm btn-primary">
                                                                    Pulang
                                                                </button>
                                                            </form>
                                                            <form method="post"
                                                                action="{{ Route('admin.absen.pendidik.destroy', $id = $row->absensi_id) }}">
                                                                @method('delete')
                                                                @csrf
                                                                <button type="submit" class="btn btn-sm btn-danger">
                                                                    Hapus
                                                                </button>
                                                            </form>
                                                        @break

                                                        @case('pulang')
                                                            <span class="text-success">Selesai</span>
                                                            <form method="post"
                                                                action="{{ Route('admin.absen.pendidik.destroy', $id = $row->absensi_id) }}">
                                                                @method('delete')
                                                                @csrf
                                                                <button type="submit" class="btn btn-sm btn-danger">
                                                                    Hapus
                                                                </button>
                                                            </form>
                                                        @break

                                                        @case('non_hadir')
                                                            <span class="text-success">Selesai</span>
                                                            <form method="post"
                                                                action="{{ Route('admin.absen.pendidik.destroy', $id = $row->absensi_id) }}">
                                                                @method('delete')
                                                                @csrf
                                                                <button type="submit" class="btn btn-sm btn-danger">
                                                                    Hapus
                                                                </button>
                                                            </form>
                                                        @break
                                                    @endswitch
                                                @else
                                                    <span class="text-muted">Belum waktunya absen</span>
                                                @endif
                                            @else
                                                <span class="text-danger">Pilih sesi terlebih dahulu</span>
                                            @endif
                                        </div>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <x-main.footer></x-main.footer>
