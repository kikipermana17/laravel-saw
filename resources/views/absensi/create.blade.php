@extends('layouts.app')

@section('title', 'Absensi')

@section('halaman', 'Absensi')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Absensi Hari Ini</h3>
                </div>
                <div class="card-body">
                    @if($absensiHariIni)
                        <div class="alert alert-info bg-dark">
                            <h5 class="text-white"><i class="icon fas fa-info"></i> Status Absensi Hari Ini</h5>
                            <p class="text-white"><strong>Tanggal:</strong> {{ $absensiHariIni->tanggal->format('d/m/Y') }}</p>
                            
                            @if($absensiHariIni->waktu_masuk)
                                <p class="text-white"><strong>Waktu Masuk:</strong> {{ $absensiHariIni->waktu_masuk->format('H:i:s') }}</p>
                                <p class="text-white"><strong>Status:</strong> 
                                    <span class="badge badge-{{ $absensiHariIni->status == 'hadir' ? 'success' : 'warning' }}">
                                        {{ ucfirst($absensiHariIni->status) }}
                                    </span>
                                </p>
                            @endif
                            
                            @if($absensiHariIni->waktu_keluar)
                                <p class="text-white"><strong>Waktu Keluar:</strong> {{ $absensiHariIni->waktu_keluar->format('H:i:s') }}</p>
                            @endif
                        </div>
                    @endif

                    <form action="{{ route('absensi.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="form-group">
                            <label for="tipe">Tipe Absensi</label>
                            <select name="tipe" id="tipe" class="form-control @error('tipe') is-invalid @enderror" required>
                                <option value="">Pilih Tipe Absensi</option>
                                @if(!$absensiHariIni || !$absensiHariIni->waktu_masuk)
                                    <option value="masuk" {{ old('tipe') == 'masuk' ? 'selected' : '' }}>Masuk</option>
                                @endif
                                @if($absensiHariIni && $absensiHariIni->waktu_masuk && !$absensiHariIni->waktu_keluar)
                                    <option value="keluar" {{ old('tipe') == 'keluar' ? 'selected' : '' }}>Keluar</option>
                                @endif
                            </select>
                            @error('tipe')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Ambil Foto Wajah (Webcam)</label>
                            <div>
                                <video id="webcam" width="320" height="240" autoplay playsinline muted style="border:1px solid #ccc; background:black;"></video>
                                <br>
                                <button type="button" id="snapBtn" class="btn btn-info mt-2 mb-2"><i class="fas fa-camera"></i> Ambil Foto</button>
                                <canvas id="canvas" width="320" height="240" style="display: none;"></canvas>
                            </div>
                            <div id="preview-container" style="display:none;">
                                <label>Preview Foto:</label>
                                <br>
                                <img id="preview-image" src="" class="img-thumbnail mb-2" style="max-width: 300px; max-height: 300px;">
                            </div>
                            <input type="hidden" name="foto" id="fotoInput">
                            <small class="form-text text-white text-muted">Pastikan wajah Anda jelas, tidak gelap.</small>
                        </div>

                        <div class="form-group text-dark" id="recognize-result" style="display:none;">
                            <label>Hasil Pengenalan Wajah:</label>
                            <div id="recognize-message" class=""></div>
                        </div>

                        <div class="form-group">
                            <button type="submit" id="submitBtn" class="btn btn-primary btn-lg">
                                <i class="fas fa-camera"></i> Submit Absensi
                            </button>
                            <a href="{{ route('absensi.index') }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const webcam = document.getElementById('webcam');
    const canvas = document.getElementById('canvas');
    const snapBtn = document.getElementById('snapBtn');
    const previewImage = document.getElementById('preview-image');
    const previewContainer = document.getElementById('preview-container');
    const fotoInput = document.getElementById('fotoInput');
    const submitBtn = document.getElementById('submitBtn');
    const recognizeResult = document.getElementById('recognize-result');
    const recognizeMessage = document.getElementById('recognize-message');
    const threshold = 0.85; // 85% probability min absensi

    function showRecognitionStatus(msg, success) {
        recognizeResult.style.display = 'block';
        recognizeMessage.innerHTML = msg;
        recognizeMessage.className = success ? 'alert alert-success' : 'alert alert-danger';
    }

    // Reset tampilan
    submitBtn.disabled = true;
    recognizeResult.style.display = 'none';
    previewContainer.style.display = 'none';
    fotoInput.value = "";

    // Inisialisasi webcam
    navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" }, audio: false })
        .then(function(stream) {
            webcam.srcObject = stream;
            webcam.onloadedmetadata = function() {
                webcam.play();
            };
        })
        .catch(function(err) {
            showRecognitionStatus('Tidak dapat mengakses webcam: ' + err.message, false);
            console.log("Webcam error:", err);
        });

    snapBtn.addEventListener('click', function() {
        canvas.getContext('2d').drawImage(webcam, 0, 0, canvas.width, canvas.height);
        const imageData = canvas.toDataURL('image/jpeg', 0.95);

        previewImage.src = imageData;
        previewContainer.style.display = 'block';
        submitBtn.disabled = true;
        fotoInput.value = "";

        showRecognitionStatus("Mengenali wajah...", false);

        fetch("{{ route('absensi.recognize') }}", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ image: imageData })
        })
        .then(resp => resp.json())
        .then(data => {
            if(data.success && data.face) {
                const proba = data.face.probability;
                const name = data.face.name ?? 'Tidak dikenal';
                if(proba >= threshold) {
                    showRecognitionStatus(
                        `<b>Wajah dikenali sebagai:</b> ${name}<br><b>Probabilitas:</b> ${Math.round(proba*100)}%.<br>Bisa melakukan absensi.`, true);
                    fotoInput.value = imageData;
                    submitBtn.disabled = false;
                } else {
                    showRecognitionStatus(
                        `<b>Probabilitas:</b> ${Math.round(proba*100)}%.<br>Terlalu rendah, silakan foto ulang.`,
                        false);
                    submitBtn.disabled = true;
                }
            } else {
                showRecognitionStatus(data.message || 'Wajah tidak dikenali, silakan ulangi.', false);
                submitBtn.disabled = true;
            }
        }).catch(() => {
            showRecognitionStatus('Terjadi error pada server. Silakan ulangi.', false);
            submitBtn.disabled = true;
        });
    });
});
</script>
@endpush
@endsection