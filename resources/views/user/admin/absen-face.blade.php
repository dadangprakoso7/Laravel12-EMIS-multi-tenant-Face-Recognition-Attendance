<x-main.header></x-main.header>
<script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
<x-main.sidebar></x-main.sidebar>
<x-main.topbar></x-main.topbar>

<div class="section section-lg">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10">
                <h3 class="text-center">Absensi Face Recognition</h3>
                <div class="alert alert-info">
                    <strong>Info:</strong> Sistem akan mendeteksi wajah pendidik dan santri secara otomatis. Pastikan
                    wajah terlihat jelas di depan kamera.
                </div>

                <div class="d-flex justify-content-center mb-4">
                    <div class="btn-group" role="group">
                        <button id="rolePendidik" class="btn btn-outline-primary active">Mode Pendidik</button>
                        <button id="roleSantri" class="btn btn-outline-primary">Mode Santri</button>
                        <button id="roleAll" class="btn btn-primary">Semua</button>
                    </div>
                </div>

                <div class="card shadow-soft border-light mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Status Sesi Pembelajaran</h5>
                                @if ($currentSesi)
                                    <div class="alert alert-success">
                                        <strong>Sesi Aktif:</strong> {{ $currentSesi->nama_sesi }}
                                        <div>{{ $currentSesi->jam_mulai }} - {{ $currentSesi->jam_selesai }}</div>
                                    </div>
                                @else
                                    <div class="alert alert-warning">
                                        Tidak ada sesi pembelajaran aktif saat ini
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <h5>Statistik Hari Ini</h5>
                                <div class="d-flex justify-content-around text-center">
                                    <div>
                                        <div class="h2 mb-0 text-primary" id="pendidikCount">{{ $pendidikAbsenCount }}
                                        </div>
                                        <small>Pendidik</small>
                                    </div>
                                    <div>
                                        <div class="h2 mb-0 text-success" id="santriCount">{{ $santriAbsenCount }}</div>
                                        <small>Santri</small>
                                    </div>
                                    <div>
                                        <div class="h2 mb-0 text-info" id="totalCount">
                                            {{ $pendidikAbsenCount + $santriAbsenCount }}</div>
                                        <small>Total</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="section bg-primary pt-0 section-lg">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8">
                <div class="card shadow-soft border-light mb-4">
                    <div class="card-body text-center">
                        <div class="position-relative mb-4">
                            <div id="cameraContainer" class="ratio ratio-16x9 mb-3">
                                <video id="video" class="rounded" autoplay muted playsinline></video>
                                <canvas id="canvas" class="position-absolute top-0 start-0 rounded"></canvas>
                            </div>
                            <div id="cameraPlaceholder" class="d-none">
                                <div class="alert alert-warning d-flex align-items-center">
                                    <i class="fas fa-exclamation-triangle me-3 fa-2x"></i>
                                    <div>
                                        <h5 class="mb-1">Kamera Tidak Dapat Diakses</h5>
                                        <p class="mb-0">Pastikan Anda memberikan izin akses kamera dan perangkat Anda
                                            mendukung.</p>
                                    </div>
                                </div>
                                <div class="d-grid gap-2 mt-3">
                                    <button id="retryCameraButton" class="btn btn-primary">
                                        <i class="fas fa-redo me-2"></i>Coba Lagi
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-center gap-2">
                            <button id="startButton" class="btn btn-primary">
                                <i class="fas fa-play me-2"></i>Mulai Kamera
                            </button>
                            <button id="stopButton" class="btn btn-danger">
                                <i class="fas fa-stop me-2"></i>Hentikan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card shadow-soft border-light">
                    <div class="card-header pb-0">
                        <h5 class="mb-0">
                            <i class="fas fa-history me-2"></i>Log Absensi
                            <span id="logCount" class="badge bg-primary rounded-pill ms-2">0</span>
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div id="attendanceLogs" class="list-group list-group-flush"
                            style="max-height: 400px; overflow-y: auto;">
                            <div class="list-group-item text-center py-4 text-muted" id="emptyLogMessage">
                                <i class="fas fa-inbox fa-2x mb-3"></i>
                                <p>Belum ada absensi tercatat</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Global variables
    let video = document.getElementById('video');
    let canvas = document.getElementById('canvas');
    let ctx = canvas.getContext('2d');
    let intervalId;
    let isRunning = false;
    let faceMatcher;
    let currentRole = 'all'; // 'pendidik', 'santri', or 'all'
    let stream = null;

    // Models path
    const modelsPath = "{{ asset('models/face-api') }}";
    const currentSesiId = "{{ $currentSesi->id ?? '' }}";
    const currentTanggal = "{{ date('Y-m-d') }}";

    // Stats counters
    let pendidikCount = {{ $pendidikAbsenCount }};
    let santriCount = {{ $santriAbsenCount }};
    let totalCount = {{ $pendidikAbsenCount + $santriAbsenCount }};

    // Update UI with initial counts
    document.getElementById('pendidikCount').textContent = pendidikCount;
    document.getElementById('santriCount').textContent = santriCount;
    document.getElementById('totalCount').textContent = totalCount;

    // Load models
    async function loadModels() {
        try {
            console.log('Memulai pemuatan model dari:', modelsPath);

            await faceapi.nets.tinyFaceDetector.loadFromUri(
                `${modelsPath}/tiny_face_detector_model-weights_manifest.json`);
            await faceapi.nets.faceLandmark68Net.loadFromUri(
                `${modelsPath}/face_landmark_68_model-weights_manifest.json`);
            await faceapi.nets.faceRecognitionNet.loadFromUri(
                `${modelsPath}/face_recognition_model-weights_manifest.json`);

            console.log('Model berhasil dimuat');
            return true;
        } catch (err) {
            console.error("Error loading models: ", err);

            let errorMsg = `Gagal memuat model: ${err.message}<br>`;
            errorMsg += `Pastikan file model ada di: ${modelsPath}`;

            showError(errorMsg);
            return false;
        }
    }

    // Start camera
    async function startCamera() {
        try {
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
            }

            stream = await navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: "user",
                    width: {
                        ideal: 1280
                    },
                    height: {
                        ideal: 720
                    }
                }
            });

            video.srcObject = stream;

            video.addEventListener('loadedmetadata', () => {
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
            });

            document.getElementById('cameraPlaceholder').classList.add('d-none');
            document.getElementById('cameraContainer').classList.remove('d-none');

            return true;
        } catch (err) {
            console.error("Error accessing camera: ", err);

            let errorMessage = 'Tidak dapat mengakses kamera.';
            if (err.name === 'NotAllowedError') {
                errorMessage = 'Izin kamera ditolak. Silakan berikan izin akses kamera.';
            } else if (err.name === 'NotFoundError' || err.name === 'OverconstrainedError') {
                errorMessage = 'Kamera tidak ditemukan. Pastikan perangkat memiliki kamera yang berfungsi.';
            }

            showError(errorMessage);
            document.getElementById('cameraPlaceholder').classList.remove('d-none');
            document.getElementById('cameraContainer').classList.add('d-none');

            return false;
        }
    }

    // Initialize face matcher
    async function initializeFaceMatcher() {
        try {
            document.getElementById('startButton').disabled = true;
            document.getElementById('startButton').innerHTML =
                '<i class="fas fa-spinner fa-spin me-2"></i>Memuat data...';

            const response = await fetch("{{ route('admin.absen.face.getFace') }}");
            const descriptors = await response.json();

            const labeledDescriptors = descriptors.map(item => {
                const descriptorArray = JSON.parse(item.descriptor);
                const label = `${item.role}_${item.identifier}`;
                return new faceapi.LabeledFaceDescriptors(
                    label,
                    [new Float32Array(descriptorArray)]
                );
            });

            faceMatcher = new faceapi.FaceMatcher(labeledDescriptors, 0.65);
            console.log('Face matcher initialized');

            document.getElementById('startButton').disabled = false;
            document.getElementById('startButton').innerHTML = '<i class="fas fa-play me-2"></i>Mulai Deteksi';

            return true;
        } catch (error) {
            console.error('Error initializing face matcher:', error);
            showError('Gagal memuat data wajah dari server: ' + error.message);
            document.getElementById('startButton').disabled = false;
            document.getElementById('startButton').innerHTML = '<i class="fas fa-play me-2"></i>Mulai Kamera';
            return false;
        }
    }

    // Enhanced detect faces and recognize - WITH BETTER ERROR HANDLING
    async function detectFaces() {
        if (!faceMatcher || !stream) return;

        try {
            const displaySize = {
                width: video.videoWidth,
                height: video.videoHeight
            };

            faceapi.matchDimensions(canvas, displaySize);

            const detections = await faceapi.detectAllFaces(
                video,
                new faceapi.TinyFaceDetectorOptions()
            ).withFaceLandmarks().withFaceDescriptors();

            const resizedDetections = faceapi.resizeResults(detections, displaySize);
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            faceapi.draw.drawDetections(canvas, resizedDetections);

            resizedDetections.forEach(detection => {
                const bestMatch = faceMatcher.findBestMatch(detection.descriptor);
                if (bestMatch.label !== 'unknown') {
                    const [role, identifier] = bestMatch.label.split('_');

                    if (currentRole === 'all' || currentRole === role) {
                        const box = detection.detection.box;
                        const drawBox = new faceapi.draw.DrawBox(box, {
                            label: bestMatch.toString(),
                            boxColor: role === 'pendidik' ? 'blue' : 'green'
                        });
                        drawBox.draw(canvas);

                        // Call attendance function
                        doAttendance(identifier, role);
                    }
                }
            });
        } catch (error) {
            console.error('Face detection error:', error);
            // Don't show error for each detection failure, just log it
        }
    }

    // FIXED: Do attendance via AJAX with proper error handling
    async function doAttendance(identifier, role) {
        const recognitionKey = `${role}_${identifier}`;

        // Prevent spam detection - reduce cooldown to 5 seconds
        if (window.lastAttendance && window.lastAttendance[recognitionKey] &&
            (Date.now() - window.lastAttendance[recognitionKey]) < 5000) {
            return;
        }

        if (!window.lastAttendance) window.lastAttendance = {};
        window.lastAttendance[recognitionKey] = Date.now();

        try {
            // Show processing indicator
            showProcessingNotification(identifier, role);

            const response = await fetch("{{ route('admin.absen.face.doAbsen') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    identifier: identifier,
                    role: role,
                    tanggal_absensi: currentTanggal,
                    sesi_pembelajaran_id: currentSesiId
                })
            });

            const result = await response.json();

            // Remove processing indicator
            removeProcessingNotification();

            if (response.ok && result.success) {
                // Success - show attendance notification
                showAttendanceNotification(result);
                updateStats(role, result.jenis_absen); // Pass jenis_absen parameter

                // Update cooldown for successful attendance
                window.lastAttendance[recognitionKey] = Date.now();
            } else {
                // Server responded but with error
                const errorMessage = result.message || 'Absensi gagal';
                showAttendanceError(identifier, role, errorMessage);
            }
        } catch (error) {
            // Network or other errors
            console.error('Attendance error:', error);
            removeProcessingNotification();
            showAttendanceError(identifier, role, 'Kesalahan jaringan: ' + error.message);
        }
    }

    // Show processing notification
    function showProcessingNotification(identifier, role) {
        const logsContainer = document.getElementById('attendanceLogs');
        const emptyLogMessage = document.getElementById('emptyLogMessage');

        if (emptyLogMessage) {
            emptyLogMessage.style.display = 'none';
        }

        const roleText = role === 'pendidik' ? 'Pendidik' : 'Santri';

        const notification = document.createElement('div');
        notification.className = 'alert alert-info mb-2 processing-notification';
        notification.innerHTML = `
            <div class="d-flex align-items-center">
                <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                <div>Memproses absensi ${roleText} dengan ID: <strong>${identifier}</strong>...</div>
            </div>
        `;

        logsContainer.insertBefore(notification, logsContainer.firstChild);
    }

    // Remove processing notification
    function removeProcessingNotification() {
        const processingNotifications = document.querySelectorAll('.processing-notification');
        processingNotifications.forEach(notification => notification.remove());
    }

    // Show attendance error
    function showAttendanceError(identifier, role, errorMessage) {
        const logsContainer = document.getElementById('attendanceLogs');
        const emptyLogMessage = document.getElementById('emptyLogMessage');

        if (emptyLogMessage) {
            emptyLogMessage.style.display = 'none';
        }

        const roleText = role === 'pendidik' ? 'Pendidik' : 'Santri';

        const notification = document.createElement('div');
        notification.className = 'alert alert-warning mb-2';
        notification.innerHTML = `
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <strong>${roleText} (${identifier}):</strong> ${errorMessage}
                </div>
                <button type="button" class="btn-close btn-close-sm" onclick="this.parentElement.parentElement.remove()"></button>
            </div>
        `;

        logsContainer.insertBefore(notification, logsContainer.firstChild);

        // Animation for new notification
        notification.animate([{
                opacity: 0,
                transform: 'translateY(-20px)'
            },
            {
                opacity: 1,
                transform: 'translateY(0)'
            }
        ], {
            duration: 500,
            easing: 'ease-out'
        });

        // Update log count
        const logCount = document.getElementById('logCount');
        logCount.textContent = parseInt(logCount.textContent) + 1;

        // Auto remove after 8 seconds
        setTimeout(() => {
            if (notification.parentElement) {
                notification.animate([{
                        opacity: 1
                    },
                    {
                        opacity: 0
                    }
                ], {
                    duration: 500,
                    easing: 'ease-in'
                }).onfinish = () => {
                    if (notification.parentElement) {
                        notification.remove();

                        // Show empty message if no logs left
                        if (logsContainer.children.length === 1 && emptyLogMessage) {
                            emptyLogMessage.style.display = 'block';
                        }

                        // Update log count
                        const currentCount = parseInt(logCount.textContent);
                        if (currentCount > 0) {
                            logCount.textContent = currentCount - 1;
                        }
                    }
                };
            }
        }, 8000);
    }

    // ENHANCED: Show attendance notification (SUCCESS)
    function showAttendanceNotification(data) {
        const logsContainer = document.getElementById('attendanceLogs');
        const emptyLogMessage = document.getElementById('emptyLogMessage');

        // Hide empty message if it exists
        if (emptyLogMessage) {
            emptyLogMessage.style.display = 'none';
        }

        // Format date and time
        const waktu = new Date(data.waktu);
        const formattedDate = waktu.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        });
        const formattedTime = waktu.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });

        // Determine notification type and role text
        const alertType = data.jenis_absen === 'Masuk' ? 'success' : 'primary';
        const roleText = data.role === 'pendidik' ? 'Pendidik' : 'Santri';
        const icon = data.jenis_absen === 'Masuk' ? 'fa-sign-in-alt' : 'fa-sign-out-alt';

        // Create notification element
        const notification = document.createElement('div');
        notification.className = `alert alert-${alertType} mb-2`;
        notification.innerHTML = `
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <i class="fas ${icon} me-2 fa-lg"></i>
                    <div>
                        <strong>${roleText} ${data.nama}</strong> berhasil absen <strong>${data.jenis_absen}</strong><br>
                        <small class="text-muted">
                            ${formattedDate} ${formattedTime} | Sesi: ${data.sesi_nama}
                        </small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-sm" onclick="this.parentElement.parentElement.remove()"></button>
            </div>
        `;

        // Add notification at the top
        logsContainer.insertBefore(notification, logsContainer.firstChild);

        // Animation for new notification
        notification.animate([{
                opacity: 0,
                transform: 'translateY(-20px)',
                scale: '0.95'
            },
            {
                opacity: 1,
                transform: 'translateY(0)',
                scale: '1'
            }
        ], {
            duration: 600,
            easing: 'ease-out'
        });

        // Update log count
        const logCount = document.getElementById('logCount');
        logCount.textContent = parseInt(logCount.textContent) + 1;

        // Success sound (if available)
        try {
            // You can add a success sound here
            // const audio = new Audio('/path/to/success-sound.mp3');
            // audio.play().catch(() => {});
        } catch (e) {
            // Ignore audio errors
        }

        // Auto remove after 10 seconds
        setTimeout(() => {
            if (notification.parentElement) {
                notification.animate([{
                        opacity: 1,
                        transform: 'scale(1)'
                    },
                    {
                        opacity: 0,
                        transform: 'scale(0.95)'
                    }
                ], {
                    duration: 500,
                    easing: 'ease-in'
                }).onfinish = () => {
                    if (notification.parentElement) {
                        notification.remove();

                        // Show empty message if no logs left
                        if (logsContainer.children.length === 1 && emptyLogMessage) {
                            emptyLogMessage.style.display = 'block';
                        }

                        // Update log count
                        const currentCount = parseInt(logCount.textContent);
                        if (currentCount > 0) {
                            logCount.textContent = currentCount - 1;
                        }
                    }
                };
            }
        }, 10000);
    }

    // Update stats counters - FIXED VERSION
    function updateStats(role, jenisAbsen) {
        const pendidikElement = document.getElementById('pendidikCount');
        const santriElement = document.getElementById('santriCount');
        const totalElement = document.getElementById('totalCount');

        // Only increment on "Masuk" (first attendance), not on "Pulang"
        if (jenisAbsen === 'Masuk') {
            if (role === 'pendidik') {
                const currentCount = parseInt(pendidikElement.textContent);
                pendidikElement.textContent = currentCount + 1;

                // Add animation to pendidik counter
                pendidikElement.classList.add('stats-highlight');
                setTimeout(() => {
                    pendidikElement.classList.remove('stats-highlight');
                }, 600);

            } else if (role === 'santri') {
                const currentCount = parseInt(santriElement.textContent);
                santriElement.textContent = currentCount + 1;

                // Add animation to santri counter
                santriElement.classList.add('stats-highlight');
                setTimeout(() => {
                    santriElement.classList.remove('stats-highlight');
                }, 600);
            }

            // Update total count
            const newTotal = parseInt(pendidikElement.textContent) + parseInt(santriElement.textContent);
            totalElement.textContent = newTotal;

            // Add animation to total counter
            totalElement.classList.add('stats-highlight');
            setTimeout(() => {
                totalElement.classList.remove('stats-highlight');
            }, 600);

            // Log untuk debugging
            console.log(
                `Stats updated: ${role} ${jenisAbsen} - Pendidik: ${pendidikElement.textContent}, Santri: ${santriElement.textContent}, Total: ${totalElement.textContent}`
                );
        } else {
            console.log(`No stats update for ${role} ${jenisAbsen} (only count 'Masuk')`);
        }
    }

    // Start recognition
    async function startRecognition() {
        if (isRunning) return;

        const modelsLoaded = await loadModels();
        if (!modelsLoaded) {
            showError('Tidak dapat memulai karena model tidak dimuat');
            return;
        }

        const cameraStarted = await startCamera();
        if (!cameraStarted) return;

        isRunning = true;

        document.getElementById('startButton').disabled = true;
        document.getElementById('startButton').innerHTML =
            '<i class="fas fa-spinner fa-spin me-2"></i>Mendeteksi...';

        const matcherInitialized = await initializeFaceMatcher();
        if (!matcherInitialized) {
            document.getElementById('startButton').disabled = false;
            document.getElementById('startButton').innerHTML = '<i class="fas fa-play me-2"></i>Mulai Deteksi';
            return;
        }

        intervalId = setInterval(detectFaces, 800);
    }

    // Stop recognition
    function stopRecognition() {
        if (!isRunning) return;
        isRunning = false;
        clearInterval(intervalId);

        if (stream) {
            stream.getTracks().forEach(track => track.stop());
            stream = null;
        }

        document.getElementById('startButton').disabled = false;
        document.getElementById('startButton').innerHTML = '<i class="fas fa-play me-2"></i>Mulai Kamera';
    }

    // Show error message
    function showError(message) {
        document.querySelectorAll('.global-error-alert').forEach(el => el.remove());

        const alert = document.createElement('div');
        alert.className = 'global-error-alert alert alert-danger alert-dismissible fade show';
        alert.style.position = 'fixed';
        alert.style.bottom = '20px';
        alert.style.right = '20px';
        alert.style.zIndex = '10000';
        alert.innerHTML = `
            <strong>Error:</strong> ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        document.body.appendChild(alert);

        new bootstrap.Alert(alert);

        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getInstance(alert);
            if (bsAlert) bsAlert.close();
        }, 8000);
    }

    // Event listeners
    document.getElementById('startButton').addEventListener('click', async () => {
        await startRecognition();
    });

    document.getElementById('stopButton').addEventListener('click', () => {
        stopRecognition();
    });

    document.getElementById('retryCameraButton').addEventListener('click', async () => {
        const cameraStarted = await startCamera();
        if (cameraStarted && !isRunning) {
            await startRecognition();
        }
    });

    // Role filter buttons
    document.getElementById('rolePendidik').addEventListener('click', () => {
        document.getElementById('rolePendidik').classList.add('active');
        document.getElementById('roleSantri').classList.remove('active');
        document.getElementById('roleAll').classList.remove('active');
        currentRole = 'pendidik';
    });

    document.getElementById('roleSantri').addEventListener('click', () => {
        document.getElementById('rolePendidik').classList.remove('active');
        document.getElementById('roleSantri').classList.add('active');
        document.getElementById('roleAll').classList.remove('active');
        currentRole = 'santri';
    });

    document.getElementById('roleAll').addEventListener('click', () => {
        document.getElementById('rolePendidik').classList.remove('active');
        document.getElementById('roleSantri').classList.remove('active');
        document.getElementById('roleAll').classList.add('active');
        currentRole = 'all';
    });

    // Initialize on load
    window.addEventListener('load', () => {
        faceapi.tf.setBackend('webgl').catch(() => {
            console.warn('WebGL backend not available, using CPU backend');
            faceapi.tf.setBackend('cpu');
        });

        document.getElementById('cameraContainer').classList.add('d-none');
        document.getElementById('cameraPlaceholder').classList.add('d-none');

        // Debug: Check if counter elements exist
        console.log('Counter elements check:');
        console.log('pendidikCount:', document.getElementById('pendidikCount'));
        console.log('santriCount:', document.getElementById('santriCount'));
        console.log('totalCount:', document.getElementById('totalCount'));

        loadModels().then(() => {
            console.log('Model preloaded');
        }).catch(err => {
            console.error('Preload model gagal:', err);
        });
    });
</script>

<style>
    .icon-shape {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .list-group-item.pendidik {
        border-left: 4px solid #4e73df;
    }

    .list-group-item.santri {
        border-left: 4px solid #1cc88a;
    }

    .btn-group .btn {
        border-radius: 0.375rem !important;
    }

    .btn-group .btn:not(:last-child) {
        margin-right: 5px;
    }

    #video,
    #canvas {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .global-error-alert {
        max-width: 400px;
    }

    #cameraContainer {
        background-color: #000;
        border-radius: 10px;
        overflow: hidden;
    }

    #attendanceLogs .alert {
        margin: 0.75rem;
        border-radius: 0.5rem;
        animation: fadeIn 0.5s ease-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Enhanced styles for better notifications */
    .processing-notification {
        border-left: 4px solid #17a2b8;
    }

    .alert-success {
        border-left: 4px solid #28a745;
    }

    .alert-warning {
        border-left: 4px solid #ffc107;
    }

    .alert-primary {
        border-left: 4px solid #007bff;
    }

    .btn-close-sm {
        font-size: 0.75rem;
    }

    .spinner-border-sm {
        width: 1rem;
        height: 1rem;
    }

    /* Counter animation styles */
    .h2 {
        transition: all 0.3s ease;
    }

    .stats-highlight {
        animation: statsHighlight 0.6s ease-out;
    }

    @keyframes statsHighlight {
        0% {
            transform: scale(1);
            background-color: transparent;
        }

        50% {
            transform: scale(1.15);
            background-color: #d4edda;
            color: #155724;
            border-radius: 8px;
        }

        100% {
            transform: scale(1);
            background-color: transparent;
        }
    }

    .stats-highlight {
        animation: statsHighlight 0.6s ease-out;
        padding: 2px 6px;
    }
</style>

<x-main.footer></x-main.footer>
