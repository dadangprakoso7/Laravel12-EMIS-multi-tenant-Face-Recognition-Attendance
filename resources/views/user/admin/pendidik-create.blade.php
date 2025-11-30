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
                <h4 class="header-title">Tambah Pendidik</h4>

                <form id="pendidikForm" enctype="multipart/form-data" action="{{ route('admin.pendidik.store') }}"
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
                        <div class="mb-3 col-md-6">
                            <label for="nama_pendidik" class="form-label">Nama Pendidik</label>
                            <input type="text" class="form-control @error('nama_pendidik') is-invalid @enderror"
                                id="nama_pendidik" placeholder="Nama Pendidik" name="nama_pendidik"
                                value="{{ old('nama_pendidik') }}">
                            @error('nama_pendidik')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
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
                            <label for="email_pendidik" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email_pendidik') is-invalid @enderror"
                                id="email_pendidik" placeholder="Email" name="email_pendidik"
                                value="{{ old('email_pendidik') }}">
                            @error('email_pendidik')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="telepon_pendidik" class="form-label">Telepon</label>
                            <input type="text" class="form-control @error('telepon_pendidik') is-invalid @enderror"
                                id="telepon_pendidik" placeholder="Telepon" name="telepon_pendidik"
                                value="{{ old('telepon_pendidik') }}">
                            @error('telepon_pendidik')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="mb-3 col-md-6">
                            <label for="upah_harian" class="form-label">Upah Harian</label>
                            <input type="number" class="form-control @error('upah_harian') is-invalid @enderror"
                                id="upah_harian" placeholder="Upah Harian" name="upah_harian"
                                value="{{ old('upah_harian') }}">
                            @error('upah_harian')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="jabatan" class="form-label">Jabatan</label>
                            <input type="text" class="form-control @error('jabatan') is-invalid @enderror"
                                id="jabatan" placeholder="Jabatan" name="jabatan" value="{{ old('jabatan') }}">
                            @error('jabatan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="mb-3 col-md-6">
                            <label for="tunjangan_jabatan" class="form-label">Tunjangan Jabatan</label>
                            <input type="number"
                                class="form-control @error('tunjangan_jabatan') is-invalid @enderror"
                                id="tunjangan_jabatan" placeholder="Tunjangan Jabatan" name="tunjangan_jabatan"
                                value="{{ old('tunjangan_jabatan') }}">
                            @error('tunjangan_jabatan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="fotoPendidikInput" class="form-label">Foto Pendidik</label>
                            <input type="file" class="form-control @error('foto_pendidik') is-invalid @enderror"
                                id="fotoPendidikInput" name="foto_pendidik">
                            @error('foto_pendidik')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <input type="hidden" name="descriptor" id="descriptorInput">
                        </div>
                    </div>

                    <button type="submit" class="w-100 btn btn-primary" id="submitBtn">
                        Tambahkan Pendidik
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Select2 CDN -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    // Injeksi base_url() dari Laravel ke dalam variabel JavaScript
    const MODEL_URL = "{{ asset('models/face-api') }}";

    console.log('Final MODEL_URL:', MODEL_URL);

    let modelsLoaded = false; // Flag untuk melacak status pemuatan model

    // Ambil referensi elemen DOM
    const fotoPendidikInput = document.getElementById('fotoPendidikInput');
    const descriptorInput = document.getElementById('descriptorInput');
    const submitBtn = document.getElementById('submitBtn');
    const pendidikForm = document.getElementById('pendidikForm');

    // Tambahkan elemen baru untuk feedback loading model
    const loadingFeedback = document.createElement('div');
    loadingFeedback.id = 'loadingModelsFeedback';
    loadingFeedback.className = 'alert alert-info mt-3';
    loadingFeedback.innerHTML =
        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Memuat komponen pengenalan wajah... Mohon tunggu.';
    // Sisipkan loadingFeedback di dekat form atau di tempat yang terlihat
    if (pendidikForm) {
        // Sisipkan sebelum form, atau di lokasi yang strategis
        pendidikForm.parentNode.insertBefore(loadingFeedback, pendidikForm);
    }

    // Awalnya tombol submit diaktifkan karena foto tidak wajib
    if (submitBtn) {
        submitBtn.disabled = false;
    } else {
        console.warn("Elemen dengan ID 'submitBtn' tidak ditemukan.");
    }


    async function loadModels() {
        try {
            await faceapi.nets.ssdMobilenetv1.loadFromUri(MODEL_URL);
            await faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL);
            await faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL);
            console.log('Model face-api.js berhasil dimuat!');
            modelsLoaded = true; // Set flag menjadi true setelah model dimuat

            // Sembunyikan pesan loading
            if (loadingFeedback) {
                loadingFeedback.remove();
            }

            // Jika ada file yang sudah terpilih saat model selesai loading, proses descriptornya
            if (fotoPendidikInput && fotoPendidikInput.files.length > 0) {
                processImageForDescriptor(fotoPendidikInput.files[0]);
            } else {
                // Jika tidak ada file yang terpilih, pastikan tombol submit tetap aktif
                if (submitBtn) {
                    submitBtn.disabled = false;
                }
            }

        } catch (error) {
            console.error('Gagal memuat model face-api.js:', error);
            if (loadingFeedback) {
                loadingFeedback.className = 'alert alert-danger mt-3';
                loadingFeedback.innerHTML =
                    '<span class="fas fa-exclamation-triangle"></span> Gagal memuat komponen pengenalan wajah. Fungsi deteksi wajah tidak akan tersedia.';
            }
            alert(
                'Terjadi kesalahan saat memuat komponen pengenalan wajah. Fungsi deteksi wajah tidak akan berfungsi.'
            );
        }
    }

    // Panggil fungsi pemuatan model secepatnya
    loadModels();

    // Fungsi terpisah untuk memproses gambar dan mendapatkan descriptor
    async function processImageForDescriptor(file) {
        // Nonaktifkan tombol submit selama proses deteksi
        if (submitBtn) {
            submitBtn.disabled = true;
        }
        descriptorInput.value = ''; // Kosongkan descriptor sebelumnya

        // Tampilkan pesan "memproses..."
        const processingFeedback = document.createElement('div');
        processingFeedback.className = 'alert alert-warning mt-2';
        processingFeedback.innerHTML =
            '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Memproses gambar...';
        // Sisipkan di bawah input foto
        if (fotoPendidikInput) {
            fotoPendidikInput.parentNode.insertBefore(processingFeedback, fotoPendidikInput.nextSibling);
        }


        try {
            const img = await faceapi.bufferToImage(file);

            const detections = await faceapi.detectSingleFace(img)
                .withFaceLandmarks()
                .withFaceDescriptor();

            if (detections) {
                descriptorInput.value = JSON.stringify(Array.from(detections.descriptor));
                console.log('Descriptor berhasil diekstrak dan disimpan di input tersembunyi.');
                if (submitBtn) {
                    submitBtn.disabled = false; // Aktifkan tombol submit
                }
                processingFeedback.className = 'alert alert-success mt-2';
                processingFeedback.innerHTML =
                    '<span class="fas fa-check-circle"></span> Wajah berhasil dideteksi! Descriptor siap.';
                setTimeout(() => processingFeedback.remove(), 3000); // Hapus pesan setelah 3 detik
            } else {
                descriptorInput.value = '';
                if (submitBtn) {
                    submitBtn.disabled = false; // Aktifkan tombol submit (karena foto opsional)
                }
                processingFeedback.className = 'alert alert-danger mt-2';
                processingFeedback.innerHTML =
                    '<span class="fas fa-times-circle"></span> Wajah tidak terdeteksi dalam gambar. Descriptor tidak akan disimpan.';
                alert(
                    'Wajah tidak terdeteksi dalam gambar. Anda bisa tetap melanjutkan tanpa descriptor atau coba foto lain.'
                );
            }
        } catch (error) {
            console.error('Error saat memproses gambar:', error);
            descriptorInput.value = '';
            if (submitBtn) {
                submitBtn.disabled = false; // Aktifkan tombol submit (karena foto opsional)
            }
            processingFeedback.className = 'alert alert-danger mt-2';
            processingFeedback.innerHTML =
                '<span class="fas fa-exclamation-triangle"></span> Terjadi kesalahan saat memproses gambar. Descriptor tidak akan disimpan.';
            alert(
                'Terjadi kesalahan saat memproses gambar. Pastikan format gambar benar. Anda bisa tetap melanjutkan tanpa descriptor atau coba foto lain.'
            );
        } finally {
            // Pastikan processingFeedback dihapus jika masih ada (kecuali di alert danger)
            if (processingFeedback && processingFeedback.className.indexOf('alert-danger') === -1) {
                setTimeout(() => processingFeedback.remove(), 3000);
            }
        }
    }


    // Event listener untuk input file
    if (fotoPendidikInput && descriptorInput && submitBtn) {
        fotoPendidikInput.addEventListener('change', async (event) => {
            const file = event.target.files[0];

            if (!file) {
                descriptorInput.value = ''; // Kosongkan descriptor jika file dihapus
                if (submitBtn) {
                    submitBtn.disabled = false; // Aktifkan tombol submit jika tidak ada file
                }
                // Hapus pesan processing jika ada
                const existingProcessingFeedback = document.querySelector('.alert.mt-2');
                if (existingProcessingFeedback) {
                    existingProcessingFeedback.remove();
                }
                return; // Tidak ada file, keluar
            }

            if (!modelsLoaded) {
                alert(
                    'Komponen pengenalan wajah belum selesai dimuat. Mohon tunggu sebentar atau unggah tanpa descriptor.'
                );
                fotoPendidikInput.value = ''; // Kosongkan input file agar bisa memilih lagi
                descriptorInput.value = ''; // Pastikan descriptor juga kosong
                if (submitBtn) {
                    submitBtn.disabled = false; // Aktifkan tombol submit
                }
                return;
            }

            // Panggil fungsi terpisah untuk memproses gambar
            processImageForDescriptor(file);
        });
    } else {
        console.error(
            "Salah satu elemen Face-API.js (fotoPendidikInput, descriptorInput, atau submitBtn) tidak ditemukan. Fungsi Face-API.js mungkin tidak berfungsi."
        );
    }

    // Validasi saat submit (memastikan descriptor terisi hanya jika foto diunggah)
    if (pendidikForm && descriptorInput && fotoPendidikInput) {
        pendidikForm.addEventListener('submit', function(e) {
            // Jika foto diunggah TAPI descriptor kosong, maka cegah submit
            if (fotoPendidikInput.files.length > 0 && descriptorInput.value === '') {
                e.preventDefault(); // Mencegah submit
                alert(
                    'Anda mengunggah foto, tetapi descriptor wajah belum terisi atau wajah tidak terdeteksi. Mohon tunggu proses deteksi atau coba foto lain.'
                );
                // Aktifkan kembali input file untuk memudahkan pengguna mencoba lagi
                fotoPendidikInput.focus();
            }
            // Jika tidak ada foto diunggah, atau foto diunggah dan descriptor ada, biarkan submit
        });
    } else {
        console.warn(
            "Elemen 'pendidikForm', 'descriptorInput', atau 'fotoPendidikInput' tidak ditemukan. Validasi submit formulir mungkin tidak berfungsi."
        );
    }


    // Inisialisasi Select2
    $(document).ready(function() {
        $('.select2').select2({
            width: '100%',
            theme: 'bootstrap-5', // Sesuaikan jika Anda menggunakan Bootstrap versi lain
            placeholder: 'Pilih NSPQ'
        });
    });
</script>

<x-main.footer></x-main.footer>
