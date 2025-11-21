@extends('layouts.app')

@section('content')
<div class="col-md-8">
    <div class="row">
        <!-- Page header -->
        <div class="col-md-12">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h1 class="h3 mb-0 text-primary">Presensi</h1>
                            <p class="text-muted">Lakukan presensi dengan face recognition</p>
                        </div>
                        <div class="col-md-6 text-right">
                            <a href="{{ route('absensi.index') }}" class="btn btn-secondary">
                                <i class="fe fe-arrow-left fe-16 mr-2"></i>Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Absensi Hari Ini -->
        @if($absensiHariIni)
        <div class="col-md-12">
            <div class="card shadow border-left-info">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h6 class="text-uppercase text-info mb-2">Status Presensi Hari Ini</h6>
                            <p class="mb-0">
                                @if($absensiHariIni->waktu_masuk && !$absensiHariIni->waktu_keluar)
                                    Anda sudah presensi masuk pada <strong>{{ $absensiHariIni->waktu_masuk }}</strong>
                                @elseif($absensiHariIni->waktu_masuk && $absensiHariIni->waktu_keluar)
                                    Anda sudah presensi keluar pada <strong>{{ $absensiHariIni->waktu_keluar }}</strong>
                                @endif
                            </p>
                        </div>
                        <div class="col-auto">
                            <span class="fe fe-info fe-24 text-info"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @if(!$absensiHariIni || !$absensiHariIni->waktu_masuk || !$absensiHariIni->waktu_keluar)
        <!-- Webcam Section -->
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header">
                    <h4 class="card-title">Face Recognition</h4>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <!-- Webcam Container -->
                        <div id="webcam-container" class="mb-3">
                            <video id="webcam" autoplay playsinline width="640" height="480" class="rounded border"></video>
                            <canvas id="canvas" class="d-none"></canvas>
                        </div>

                        <!-- Capture Button -->
                        <div class="mb-3">
                            <button id="capture-btn" class="btn btn-primary btn-lg">
                                <i class="fe fe-camera fe-16 mr-2"></i>Ambil Foto
                            </button>
                            <button id="retake-btn" class="btn btn-secondary btn-lg d-none">
                                <i class="fe fe-refresh-ccw fe-16 mr-2"></i>Ambil Ulang
                            </button>
                        </div>

                        <!-- Captured Image -->
                        <div id="result-container" class="d-none mb-3">
                            <img id="captured-image" src="" alt="Captured" class="rounded border" width="320" height="240">
                        </div>

                        <!-- Recognition Result -->
                        <div id="recognition-result" class="alert d-none mb-3"></div>

                        <!-- Location Info -->
                        <div id="location-info" class="alert alert-info mb-2">
                            <i class="fe fe-map-pin fe-16 mr-2"></i>
                            <span id="location-text">Mendeteksi lokasi...</span>
                        </div>

                        <div class="mb-3">
                            <button type="button" id="refresh-location-btn" class="btn btn-outline-info btn-sm">
                                <i class="fe fe-refresh-ccw fe-16 mr-1"></i> Refresh Lokasi
                            </button>
                        </div>

                        <!-- Absensi Form -->
                        <form id="absensi-form" action="{{ route('absensi.store') }}" method="POST" class="d-none">
                            @csrf
                            <input type="hidden" name="foto" id="foto-data">
                            <input type="hidden" name="latitude" id="latitude">
                            <input type="hidden" name="longitude" id="longitude">
                            <input type="hidden" name="akurasi" id="akurasi">

                            <div class="form-group">
                                <label class="form-label">Tipe Presensi</label>
                                <div>
                                    @if(!$absensiHariIni || !$absensiHariIni->waktu_masuk)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="masuk" name="tipe" value="masuk" class="custom-control-input" checked>
                                        <label class="custom-control-label" for="masuk">Masuk</label>
                                    </div>
                                    @endif

                                    @if($absensiHariIni && $absensiHariIni->waktu_masuk && !$absensiHariIni->waktu_keluar)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="keluar" name="tipe" value="keluar" class="custom-control-input" checked>
                                        <label class="custom-control-label" for="keluar">Keluar</label>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success btn-lg" id="submit-btn">
                                <i class="fe fe-check fe-16 mr-2"></i>Submit Presensi
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        @else
            <div class="col-md-12">
                <div class="card shadow border-left-success">
                    <div class="card-body d-flex align-items-center">
                        <span class="fe fe-check-circle fe-32 text-success mr-3"></span>
                        <div>
                            <h5 class="mb-1">Presensi Hari Ini Selesai</h5>
                            <p class="mb-0 text-muted">
                                Anda telah melakukan presensi <strong>masuk</strong> dan <strong>pulang</strong>.
                                Silakan presensi kembali besok.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Instructions -->
        <div class="col-md-12 mt-4">
            <div class="card shadow">
                <div class="card-header">
                    <h4 class="card-title">Petunjuk Presensi</h4>
                </div>
                <div class="card-body">
                    <ol>
                        <li>Pastikan Anda berada dalam area yang ditentukan untuk Presensi</li>
                        <li>Hadapkan wajah ke kamera dengan pencahayaan yang cukup</li>
                        <li>Klik "Ambil Foto" untuk mengambil gambar wajah</li>
                        <li>Tunggu hingga sistem mengenali wajah Anda</li>
                        <li>Pilih tipe Presensi dan klik "Submit Presensi"</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let stream = null;
    let capturedImage = null;

    // Elements
    const webcam = document.getElementById('webcam');
    const canvas = document.getElementById('canvas');
    const captureBtn = document.getElementById('capture-btn');
    const retakeBtn = document.getElementById('retake-btn');
    const resultContainer = document.getElementById('result-container');
    const capturedImageEl = document.getElementById('captured-image');
    const recognitionResult = document.getElementById('recognition-result');
    const absensiForm = document.getElementById('absensi-form');
    const fotoData = document.getElementById('foto-data');
    const locationText = document.getElementById('location-text');
    const latitudeInput = document.getElementById('latitude');
    const longitudeInput = document.getElementById('longitude');
    const akurasiInput = document.getElementById('akurasi');
    const refreshLocationBtn = document.getElementById('refresh-location-btn');

    // Initialize webcam
    async function initWebcam() {
        try {
            stream = await navigator.mediaDevices.getUserMedia({
                video: {
                    width: 640,
                    height: 480,
                    facingMode: 'user'
                }
            });
            webcam.srcObject = stream;
        } catch (err) {
            console.error('Error accessing webcam:', err);
            recognitionResult.className = 'alert alert-danger';
            recognitionResult.innerHTML = 'Tidak dapat mengakses kamera. Pastikan Anda memberikan izin akses kamera.';
            recognitionResult.classList.remove('d-none');
        }
    }

    // Capture image
    captureBtn.addEventListener('click', () => {
        const context = canvas.getContext('2d');
        canvas.width = webcam.videoWidth;
        canvas.height = webcam.videoHeight;
        context.drawImage(webcam, 0, 0, canvas.width, canvas.height);

        capturedImage = canvas.toDataURL('image/jpeg');
        capturedImageEl.src = capturedImage;

        // Show result container
        resultContainer.classList.remove('d-none');
        captureBtn.classList.add('d-none');
        retakeBtn.classList.remove('d-none');

        // Recognize face
        recognizeFace(capturedImage);
    });

    // Retake photo
    retakeBtn.addEventListener('click', () => {
        resultContainer.classList.add('d-none');
        captureBtn.classList.remove('d-none');
        retakeBtn.classList.add('d-none');
        recognitionResult.classList.add('d-none');
        absensiForm.classList.add('d-none');
    });

    // Recognize face
    async function recognizeFace(imageData) {
        recognitionResult.className = 'alert alert-info';
        recognitionResult.innerHTML = '<i class="fe fe-loader fe-spin mr-2"></i>Mengenali wajah...';
        recognitionResult.classList.remove('d-none');

        try {
            const response = await fetch('{{ route("absensi.recognize") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ image: imageData })
            });

            const result = await response.json();

            if (result.success) {
                recognitionResult.className = 'alert alert-success';
                recognitionResult.innerHTML = `
                    <i class="fe fe-check-circle mr-2"></i>
                    Wajah dikenali! Probabilitas: ${(result.face.probability * 100).toFixed(2)}%
                `;
                fotoData.value = imageData;
                absensiForm.classList.remove('d-none');
            } else {
                recognitionResult.className = 'alert alert-danger';
                recognitionResult.innerHTML = `
                    <i class="fe fe-x-circle mr-2"></i>
                    ${result.message}
                `;
            }
        } catch (error) {
            recognitionResult.className = 'alert alert-danger';
            recognitionResult.innerHTML = `
                <i class="fe fe-x-circle mr-2"></i>
                Error: ${error.message}
            `;
        }
    }

    // Mengambil lokasi
    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    const accuracy = position.coords.accuracy;

                    latitudeInput.value = lat;
                    longitudeInput.value = lng;
                    akurasiInput.value = accuracy;

                    locationText.innerHTML = `
                        <strong>Lokasi terdeteksi:</strong>
                        Lat: ${lat.toFixed(6)}, Lng: ${lng.toFixed(6)}
                        (Akurasi: ${accuracy.toFixed(2)} meter)
                    `;
                },
                (error) => {
                    console.error('Error getting location:', error);
                    locationText.innerHTML = `
                        <strong>Error:</strong> Tidak dapat mengakses lokasi.
                        Pastikan GPS aktif dan izin lokasi diberikan.
                    `;
                    locationText.className = 'alert alert-warning';
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );
        } else {
            locationText.innerHTML = '<strong>Error:</strong> Browser tidak mendukung geolocation.';
            locationText.className = 'alert alert-warning';
        }
    }

    // Initialize
    document.addEventListener('DOMContentLoaded', () => {
        initWebcam();
        getLocation();

        if (refreshLocationBtn) {
            refreshLocationBtn.addEventListener('click', () => {
                locationText.innerHTML = 'Mengambil ulang lokasi...';
                getLocation();
            });
        }
    });
</script>
@endpush
