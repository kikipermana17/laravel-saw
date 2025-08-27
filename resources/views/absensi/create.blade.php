@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title">Absensi Hari Ini</h4>
                </div>
            </div>
            <div class="card-body">
                @if($absensiHariIni)
                <div class="alert alert-info">
                    <p>Anda sudah melakukan absensi hari ini:</p>
                    <ul>
                        @if($absensiHariIni->waktu_masuk)
                        <li>Masuk: {{ \Carbon\Carbon::parse($absensiHariIni->waktu_masuk)->format('H:i:s') }}</li>
                        @endif
                        @if($absensiHariIni->waktu_keluar)
                        <li>Keluar: {{ \Carbon\Carbon::parse($absensiHariIni->waktu_keluar)->format('H:i:s') }}</li>
                        @endif
                    </ul>
                </div>
                @endif

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <button id="btn-masuk" class="btn btn-primary btn-block btn-lg"
                                    onclick="startAbsen('masuk')"
                                    {{ $absensiHariIni && $absensiHariIni->waktu_masuk ? 'disabled' : '' }}>
                                <i class="fas fa-sign-in-alt"></i> Absen Masuk
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <button id="btn-keluar" class="btn btn-success btn-block btn-lg"
                                    onclick="startAbsen('keluar')"
                                    {{ !$absensiHariIni || !$absensiHariIni->waktu_masuk || $absensiHariIni->waktu_keluar ? 'disabled' : '' }}>
                                <i class="fas fa-sign-out-alt"></i> Absen Keluar
                            </button>
                        </div>
                    </div>
                </div>

                <div id="absen-section" class="d-none">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Webcam</label>
                                <div id="my-camera"></div>
                                <button id="btn-capture" class="btn btn-info btn-block mt-2" onclick="capturePhoto()">
                                    <i class="fas fa-camera"></i> Ambil Foto
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Hasil Foto</label>
                                <div id="results" class="text-center"></div>
                                <div id="face-recognition-result" class="mt-2"></div>
                            </div>
                        </div>
                    </div>

                    <form id="absen-form" method="POST" action="{{ route('absensi.store') }}">
                        @csrf
                        <input type="hidden" name="foto" id="foto">
                        <input type="hidden" name="tipe" id="tipe">
                        <input type="hidden" name="latitude" id="latitude">
                        <input type="hidden" name="longitude" id="longitude">
                        <input type="hidden" name="akurasi" id="akurasi">

                        <div class="form-group">
                            <label>Lokasi Saat Ini</label>
                            <div id="location-info" class="alert alert-warning bg-dark text-white">
                                <i class="fas fa-sync fa-spin"></i> Mendeteksi lokasi...
                            </div>
                            <div id="location-validation" class="alert d-none bg-dark text-white"></div>
                        </div>

                        <div class="form-group">
                            <button type="submit" id="btn-submit" class="btn btn-primary btn-block" disabled>
                                <i class="fas fa-paper-plane"></i> Kirim Absensi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Informasi Lokasi Absen</h4>
            </div>
            <div class="card-body">
                @if($lokasiAktif->count() > 0)
                    @foreach($lokasiAktif as $lokasi)
                    <div class="alert alert-info bg-dark text-white">
                        <h5>{{ $lokasi->nama }}</h5>
                        <p>Lat: {{ $lokasi->latitude }}, Lng: {{ $lokasi->longitude }}</p>
                        <p>Radius: {{ $lokasi->radius_meter }} meter</p>
                    </div>
                    @endforeach
                @else
                    <div class="alert alert-warning">
                        <p>Belum ada lokasi absen yang aktif. Hubungi admin.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    #my-camera video {
        width: 100%;
        border-radius: 5px;
        border: 2px solid #ddd;
    }
    #results img {
        width: 100%;
        border-radius: 5px;
        border: 2px solid #007bff;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.26/webcam.min.js"></script>
<script>
    let currentType = '';
    let currentLocation = null;
    let lokasiAktif = @json($lokasiAktif);

    function startAbsen(type) {
        currentType = type;
        $('#tipe').val(type);
        $('#absen-section').removeClass('d-none');
        $('#btn-masuk, #btn-keluar').prop('disabled', true);

        // Initialize webcam
        Webcam.set({
            width: 320,
            height: 240,
            image_format: 'jpeg',
            jpeg_quality: 90
        });
        Webcam.attach('#my-camera');

        // Get current location
        getLocation();
    }

    function capturePhoto() {
        Webcam.snap(function(data_uri) {
            $('#results').html('<img src="' + data_uri + '"/>');
            $('#foto').val(data_uri);

            // Kirim ke API untuk face recognition
            recognizeFace(data_uri);
        });
    }

    function recognizeFace(imageData) {
        $('#face-recognition-result').html('<div class="alert alert-info"><i class="fas fa-sync fa-spin"></i> Mengenali wajah...</div>');

        $.ajax({
            url: '{{ route("absensi.recognize") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                image: imageData
            },
            success: function(response) {
                if (response.success) {
                    $('#face-recognition-result').html('<div class="alert alert-success"><i class="fas fa-check-circle"></i> Wajah dikenali (' + (response.face.probability * 100).toFixed(2) + '%)</div>');

                    // Cek lokasi sebelum mengaktifkan tombol submit
                    if (currentLocation && validateLocation(currentLocation.latitude, currentLocation.longitude)) {
                        $('#btn-submit').prop('disabled', false);
                    }
                } else {
                    $('#face-recognition-result').html('<div class="alert alert-danger"><i class="fas fa-times-circle"></i> ' + response.message + '</div>');
                    $('#btn-submit').prop('disabled', true);
                }
            },
            error: function() {
                $('#face-recognition-result').html('<div class="alert alert-danger"><i class="fas fa-times-circle"></i> Error saat mengenali wajah</div>');
                $('#btn-submit').prop('disabled', true);
            }
        });
    }

    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    currentLocation = {
                        latitude: position.coords.latitude,
                        longitude: position.coords.longitude,
                        accuracy: position.coords.accuracy
                    };

                    $('#latitude').val(currentLocation.latitude);
                    $('#longitude').val(currentLocation.longitude);
                    $('#akurasi').val(currentLocation.accuracy);

                    // Validasi lokasi
                    validateLocation(currentLocation.latitude, currentLocation.longitude);
                },
                function(error) {
                    let errorMessage = 'Error mendapatkan lokasi: ';
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            errorMessage += 'Izin ditolak';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            errorMessage += 'Lokasi tidak tersedia';
                            break;
                        case error.TIMEOUT:
                            errorMessage += 'Timeout';
                            break;
                        default:
                            errorMessage += 'Error tidak diketahui';
                    }

                    $('#location-info').html('<i class="fas fa-times-circle"></i> ' + errorMessage);
                    showLocationError(errorMessage);
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );
        } else {
            const errorMessage = 'Geolocation tidak didukung browser ini';
            $('#location-info').html('<i class="fas fa-times-circle"></i> ' + errorMessage);
            showLocationError(errorMessage);
        }
    }

    function validateLocation(lat, lng) {
        if (lokasiAktif.length === 0) {
            $('#location-info').html('<i class="fas fa-check-circle text-success"></i> Lokasi ditemukan, tetapi tidak ada zona aktif');
            $('#location-validation').removeClass('d-none alert-danger alert-success').addClass('alert-warning').html('Tidak ada zona aktif. Hubungi admin.');
            $('#btn-submit').prop('disabled', false);
            return true;
        }

        let dalamZona = false;
        let lokasiTerdekat = null;
        let jarakTerdekat = null;

        // Hitung jarak ke setiap lokasi aktif
        for (let lokasi of lokasiAktif) {
            const jarak = calculateDistance(lat, lng, lokasi.latitude, lokasi.longitude);

            if (jarakTerdekat === null || jarak < jarakTerdekat) {
                jarakTerdekat = jarak;
                lokasiTerdekat = lokasi;
            }

            if (jarak <= lokasi.radius_meter) {
                dalamZona = true;
                break;
            }
        }

        if (dalamZona) {
            $('#location-info').html(
                '<i class="fas fa-check-circle text-success"></i> Lokasi valid: ' +
                lat.toFixed(6) + ', ' + lng.toFixed(6) +
                ' (Akurasi: ±' + Math.round(currentLocation.accuracy) + 'm)'
            );
            $('#location-validation').removeClass('d-none alert-danger alert-warning').addClass('alert-success').html(
                '<i class="fas fa-check-circle"></i> Anda berada dalam zona absensi yang diizinkan.'
            );
            $('#btn-submit').prop('disabled', false);
            return true;
        } else {
            const jarakFormatted = Math.round(jarakTerdekat);
            $('#location-info').html(
                '<i class="fas fa-exclamation-circle text-danger"></i> Lokasi: ' +
                lat.toFixed(6) + ', ' + lng.toFixed(6) +
                ' (Akurasi: ±' + Math.round(currentLocation.accuracy) + 'm)'
            );
            $('#location-validation').removeClass('d-none alert-success alert-warning').addClass('alert-danger').html(
                `<i class="fas fa-exclamation-circle"></i> Anda berada di luar zona absensi. Jarak ke "${lokasiTerdekat.nama}" sekitar ${jarakFormatted} m (batas ${lokasiTerdekat.radius_meter} m).`
            );

            // Tampilkan SweetAlert untuk peringatan lokasi
            showLocationWarning(lokasiTerdekat, jarakFormatted);

            $('#btn-submit').prop('disabled', true);
            return false;
        }
    }

    function calculateDistance(lat1, lon1, lat2, lon2) {
        const R = 6371000; // Radius bumi dalam meter
        const dLat = deg2rad(lat2 - lat1);
        const dLon = deg2rad(lon2 - lon1);

        const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                 Math.cos(deg2rad(lat1)) * Math.cos(deg2rad(lat2)) *
                 Math.sin(dLon/2) * Math.sin(dLon/2);

        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        const distance = R * c; // Jarak dalam meter

        return distance;
    }

    function deg2rad(deg) {
        return deg * (Math.PI/180);
    }

    function showLocationWarning(lokasi, jarak) {
        swal({
            title: 'Lokasi Tidak Valid!',
            html: `
                <div class="alert alert-danger">
                    <p><i class="fas fa-exclamation-triangle"></i> Anda berada di luar zona absensi yang diizinkan.</p>
                    <p><strong>Lokasi terdekat:</strong> ${lokasi.nama}</p>
                    <p><strong>Jarak:</strong> ${jarak} m (Batas: ${lokasi.radius_meter} m)</p>
                    <p><strong>Koordinat lokasi:</strong><br>
                    Lat: ${lokasi.latitude}<br>
                    Lng: ${lokasi.longitude}</p>
                </div>
                <p class="text-muted">Silakan pindah ke dalam zona absensi yang ditentukan untuk dapat melakukan absensi.</p>
            `,
            type: 'error',
            buttonsStyling: false,
            confirmButtonText: 'Mengerti',
            confirmButtonClass: 'btn btn-danger',
            animation: false
        });
    }

    function showLocationError(message) {
        swal({
            title: 'Error Lokasi!',
            text: message,
            type: 'error',
            buttonsStyling: false,
            confirmButtonText: 'Mengerti',
            confirmButtonClass: 'btn btn-danger'
        });
    }

    // Handle form submission
    $('#absen-form').on('submit', function(e) {
        e.preventDefault();

        if (!currentLocation) {
            swal({
                title: 'Lokasi Belum Terdeteksi',
                text: 'Silakan tunggu hingga lokasi terdeteksi atau refresh halaman.',
                type: 'warning',
                buttonsStyling: false,
                confirmButtonText: 'Mengerti',
                confirmButtonClass: 'btn btn-warning'
            });
            return;
        }

        if (!$('#foto').val()) {
            swal({
                title: 'Foto Belum Diambil',
                text: 'Silakan ambil foto terlebih dahulu.',
                type: 'warning',
                buttonsStyling: false,
                confirmButtonText: 'Mengerti',
                confirmButtonClass: 'btn btn-warning'
            });
            return;
        }

        // Validasi lokasi terakhir sebelum submit
        if (!validateLocation(currentLocation.latitude, currentLocation.longitude)) {
            return;
        }

        // Show loading
        $('#btn-submit').html('<i class="fas fa-sync fa-spin"></i> Mengirim...').prop('disabled', true);

        // Submit form
        this.submit();
    });

    // Handle error messages dari controller (jika ada)
    @if($errors->any())
        swal({
            title: 'Error!',
            text: '{{ $errors->first() }}',
            type: 'error',
            buttonsStyling: false,
            confirmButtonText: 'Mengerti',
            confirmButtonClass: 'btn btn-danger'
        });
    @endif

    // Handle success messages
    @if(session('success'))
        swal({
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            type: 'success',
            buttonsStyling: false,
            confirmButtonText: 'Mengerti',
            confirmButtonClass: 'btn btn-success'
        });
    @endif
</script>
@endpush
