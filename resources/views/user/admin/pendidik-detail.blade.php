@php
    $pendidik = $row->first();
@endphp

<x-main.header></x-main.header>
<script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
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

<!-- Foto Lama -->
@if ($pendidik->foto_pendidik)
    <div class="mb-3 text-center">
        <img src="{{ asset($pendidik->foto_pendidik) }}" alt="Foto Pendidik" class="img-thumbnail"
            style="max-height: 200px;">
    </div>
@endif

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">Edit Pendidik</h4>

                <form id="pendidikForm" enctype="multipart/form-data"
                    action="{{ route('admin.pendidik.update', $pendidik->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-2">
                        <div class="mb-3 col-md-6">
                            <label for="nspqInput" class="form-label">NSPQ</label>
                            <input type="text" class="form-control" id="nspqInput" name="nspq"
                                value="{{ $pendidik->nspq }}" readonly>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="nipInput" class="form-label">NIP</label>
                            <input type="text" class="form-control" id="nipInput" name="nip"
                                value="{{ $pendidik->nip }}" readonly>
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="mb-3 col-md-6">
                            <label for="nama_pendidik" class="form-label">Nama Pendidik</label>
                            <input type="text" class="form-control @error('nama_pendidik') is-invalid @enderror"
                                id="nama_pendidik" name="nama_pendidik"
                                value="{{ old('nama_pendidik', $pendidik->nama_pendidik) }}">
                            @error('nama_pendidik')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="email_pendidik" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email_pendidik') is-invalid @enderror"
                                id="email_pendidik" name="email_pendidik"
                                value="{{ old('email_pendidik', $pendidik->email_pendidik) }}">
                            @error('email_pendidik')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="mb-3 col-md-6">
                            <label for="telepon_pendidik" class="form-label">Telepon</label>
                            <input type="text" class="form-control @error('telepon_pendidik') is-invalid @enderror"
                                id="telepon_pendidik" name="telepon_pendidik"
                                value="{{ old('telepon_pendidik', $pendidik->telepon_pendidik) }}">
                            @error('telepon_pendidik')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="upah_harian" class="form-label">Upah Harian</label>
                            <input type="number" class="form-control @error('upah_harian') is-invalid @enderror"
                                id="upah_harian" name="upah_harian"
                                value="{{ old('upah_harian', $pendidik->upah_harian) }}">
                            @error('upah_harian')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="mb-3 col-md-6">
                            <label for="jabatan" class="form-label">Jabatan</label>
                            <input type="text" class="form-control @error('jabatan') is-invalid @enderror"
                                id="jabatan" name="jabatan" value="{{ old('jabatan', $pendidik->jabatan) }}">
                            @error('jabatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="tunjangan_jabatan" class="form-label">Tunjangan Jabatan</label>
                            <input type="number"
                                class="form-control @error('tunjangan_jabatan') is-invalid @enderror"
                                id="tunjangan_jabatan" name="tunjangan_jabatan"
                                value="{{ old('tunjangan_jabatan', $pendidik->tunjangan_jabatan) }}">
                            @error('tunjangan_jabatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Upload Foto & Hapus Foto -->
                    <div class="mb-3">
                        <label for="fotoPendidikInput" class="form-label">Foto Pendidik</label>
                        <input type="file" class="form-control @error('foto_pendidik') is-invalid @enderror"
                            id="fotoPendidikInput" name="foto_pendidik" accept="image/*">
                        @error('foto_pendidik')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" name="hapus_foto" value="1"
                                id="hapus_foto">
                            <label class="form-check-label" for="hapus_foto">
                                Hapus foto
                            </label>
                        </div>

                        <input type="hidden" name="descriptor" id="descriptorInput">

                        <!-- Preview Gambar Baru -->
                        <div id="previewContainer" class="mt-3" style="display:none;">
                            <img id="previewImage" src="" alt="Preview" class="img-thumbnail"
                                style="max-height: 200px;">
                        </div>
                    </div>

                    <button type="submit" class="w-100 btn btn-primary" id="submitBtn">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Select2 CDN -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    const MODEL_URL = "{{ asset('models/face-api') }}";
    let modelsLoaded = false;

    const fotoPendidikInput = document.getElementById('fotoPendidikInput');
    const descriptorInput = document.getElementById('descriptorInput');
    const submitBtn = document.getElementById('submitBtn');
    const pendidikForm = document.getElementById('pendidikForm');

    // Loading feedback
    const loadingFeedback = document.createElement('div');
    loadingFeedback.id = 'loadingModelsFeedback';
    loadingFeedback.className = 'alert alert-info mt-3';
    loadingFeedback.innerHTML =
        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Memuat komponen pengenalan wajah... Mohon tunggu.';
    if (pendidikForm) {
        pendidikForm.parentNode.insertBefore(loadingFeedback, pendidikForm);
    }

    if (submitBtn) {
        submitBtn.disabled = false;
    }

    async function loadModels() {
        try {
            await faceapi.nets.ssdMobilenetv1.loadFromUri(MODEL_URL);
            await faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL);
            await faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL);
            modelsLoaded = true;
            loadingFeedback.remove();
        } catch (error) {
            loadingFeedback.className = 'alert alert-danger mt-3';
            loadingFeedback.innerHTML = 'Gagal memuat komponen pengenalan wajah.';
        }
    }
    loadModels();

    async function processImageForDescriptor(file) {
        submitBtn.disabled = true;
        descriptorInput.value = '';
        try {
            const img = await faceapi.bufferToImage(file);
            const detections = await faceapi.detectSingleFace(img).withFaceLandmarks().withFaceDescriptor();

            if (detections) {
                descriptorInput.value = JSON.stringify(Array.from(detections.descriptor));
                submitBtn.disabled = false;
            } else {
                descriptorInput.value = '';
                submitBtn.disabled = false;
                alert('Wajah tidak terdeteksi dalam gambar.');
            }
        } catch (error) {
            descriptorInput.value = '';
            submitBtn.disabled = false;
            alert('Terjadi kesalahan saat memproses gambar.');
        }
    }

    fotoPendidikInput.addEventListener('change', (event) => {
        const file = event.target.files[0];
        if (file) {
            // Preview
            const previewContainer = document.getElementById('previewContainer');
            const previewImage = document.getElementById('previewImage');
            previewContainer.style.display = 'block';
            previewImage.src = URL.createObjectURL(file);

            if (modelsLoaded) {
                processImageForDescriptor(file);
            } else {
                alert('Model belum selesai dimuat.');
            }
        } else {
            document.getElementById('previewContainer').style.display = 'none';
        }
    });

    pendidikForm.addEventListener('submit', function(e) {
        if (fotoPendidikInput.files.length > 0 && descriptorInput.value === '') {
            e.preventDefault();
            alert('Descriptor belum terisi, tunggu proses selesai.');
        }
    });

    $(document).ready(function() {
        $('.select2').select2({
            width: '100%',
            theme: 'bootstrap-5'
        });
    });
</script>

<x-main.footer></x-main.footer>
