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

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">Tambah Santri</h4>

                <form id="pendidikForm" enctype="multipart/form-data" action="{{ route('admin.santri.store') }}"
                    method="POST">
                    @csrf

                    <div class="row g-2">
                        <div class="mb-3 col-md-6">
                            @if (Auth::check() && Auth::user()->role === 'admin')
                                <label for="nspqInput" class="form-label">Nama (NSPQ)</label>
                                <select name="nspq" id="nspqInput"
                                    class="form-control select2 @error('nspq') is-invalid @enderror">
                                    <option value="">-- Pilih User --</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->nspq }}"
                                            {{ old('nspq') == $user->nspq ? 'selected' : '' }}>
                                            {{ $user->name }} ({{ $user->nspq }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('nspq')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            @else
                                <input type="hidden" name="nspq" value="{{ Auth::user()->nspq ?? '' }}">
                            @endif
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="mb-3 col-md-6">
                            <label for="passwordInput" class="form-label">Password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                id="passwordInput" placeholder="Password" name="password" required />
                            @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="passwordConfirmationInput" class="form-label">Ketik Ulang Password</label>
                            <input type="password" class="form-control @error('password2') is-invalid @enderror"
                                id="passwordConfirmationInput" placeholder="Password" name="password2" required />
                            @error('password2')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="mb-3 col-md-6">
                            <label for="nama_santri" class="form-label">Nama santri</label>
                            <input type="text" class="form-control @error('nama_santri') is-invalid @enderror"
                                id="nama_santri" name="nama_santri" value="{{ old('nama_santri') }}">
                            @error('nama_santri')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="email_santri" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email_santri') is-invalid @enderror"
                                id="email_santri" name="email_santri" value="{{ old('email_santri') }}">
                            @error('email_santri')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="mb-3 col-md-6">
                            <label for="telepon_santri" class="form-label">Telepon</label>
                            <input type="text" class="form-control @error('telepon_santri') is-invalid @enderror"
                                id="telepon_santri" name="telepon_santri" value="{{ old('telepon_santri') }}">
                            @error('telepon_santri')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="tarif_spp" class="form-label">Tarif SPP</label>
                            <input type="number" class="form-control @error('tarif_spp') is-invalid @enderror"
                                id="tarif_spp" name="tarif_spp" value="{{ old('tarif_spp') }}">
                            @error('tarif_spp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="rombelSelect" class="form-label">Rombongan Belajar</label>
                        <select name="rombel_id" id="rombelSelect"
                            class="form-control @error('rombel_id') is-invalid @enderror">
                            <option value="">-- Pilih Rombel --</option>
                            @if (old('nspq') && isset($rombels))
                                @foreach ($rombels as $rombel)
                                    <option value="{{ $rombel->id }}"
                                        {{ old('rombel_id') == $rombel->id ? 'selected' : '' }}>
                                        {{ $rombel->nama_rombel }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                        @error('rombel_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Upload Foto & Hapus Foto -->
                    <div class="mb-3">
                        <label for="fotoPendidikInput" class="form-label">Foto Santri</label>
                        <input type="file" class="form-control @error('foto_santri') is-invalid @enderror"
                            id="fotoPendidikInput" name="foto_santri" accept="image/*">
                        @error('foto_santri')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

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

<x-main.footer></x-main.footer>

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
</script>

<!-- ... (kode sebelumnya) ... -->

<script>
    $(document).ready(function() {
        // Inisialisasi Select2
        $('.select2').select2({
            width: '100%',
            theme: 'bootstrap-5'
        });

        // Fungsi untuk memuat rombel berdasarkan NSPQ
        function loadRombels(nspq) {
            const rombelSelect = $('#rombelSelect');

            if (nspq) {
                console.log("Memuat rombel untuk NSPQ:", nspq); // Debugging

                // Tampilkan loading
                rombelSelect.prop('disabled', true);
                rombelSelect.html('<option value="">Memuat data rombel...</option>');

                // Lakukan AJAX untuk mengambil rombel berdasarkan nspq
                $.ajax({
                    url: "{{ route('admin.santri.getRombelByNspq') }}",
                    type: 'GET',
                    data: {
                        nspq: nspq,
                        _token: "{{ csrf_token() }}" // Tambahkan token CSRF
                    },
                    success: function(response) {
                        console.log("Response dari server:", response); // Debugging

                        rombelSelect.empty().append('<option value="">-- Pilih Rombel --</option>');

                        if (response.length > 0) {
                            $.each(response, function(key, rombel) {
                                rombelSelect.append(
                                    $('<option>', {
                                        value: rombel.id,
                                        text: rombel.nama_rombel
                                    })
                                );
                            });
                        } else {
                            rombelSelect.append(
                                '<option value="">Tidak ada rombel ditemukan</option>');
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.error("Error AJAX:", textStatus, errorThrown);
                        console.log("Response lengkap:", jqXHR.responseText);
                        rombelSelect.empty().append('<option value="">Gagal memuat data</option>');
                    },
                    complete: function() {
                        rombelSelect.prop('disabled', false);

                        // Set nilai lama jika ada
                        @if (old('rombel_id'))
                            rombelSelect.val("{{ old('rombel_id') }}").trigger('change');
                        @endif
                    }
                });
            } else {
                rombelSelect.empty().append('<option value="">-- Pilih Rombel --</option>');
            }
        }

        // Ketika nilai NSPQ berubah
        $('#nspqInput').on('change', function() {
            const nspq = $(this).val();
            console.log("NSPQ berubah:", nspq); // Debugging
            loadRombels(nspq);
        });

        // Muat awal jika ada nilai lama
        @if (old('nspq'))
            console.log("Memuat awal rombel untuk old('nspq')"); // Debugging
            loadRombels("{{ old('nspq') }}");
        @endif
    });
</script>
