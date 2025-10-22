<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="Konfirmasi kata sandi — Presensi & SAW">
  <meta name="author" content="">

  <title>Konfirmasi Kata Sandi — Presensi</title>

  <link href="https://fonts.googleapis.com/css2?family=Overpass:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/css/feather.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/app-light.css') }}">

  <style>
    body { font-family: 'Overpass', sans-serif; }
    .brand-mini img { max-height: 56px; }
    .shadow-soft { box-shadow: 0 10px 25px rgba(0,0,0,.08); }
    .input-icon { position: absolute; left: .75rem; top: 50%; transform: translateY(-50%); opacity: .65; }
    .pl-42 { padding-left: 42px !important; }
  </style>
</head>
<body>
  <div class="min-vh-100 d-flex align-items-center justify-content-center bg-white">
    <div class="w-100" style="max-width: 420px;">

      <div class="text-center mb-4 brand-mini">
        <a href="{{ url('/') }}" class="d-inline-flex align-items-center text-decoration-none">
          <img src="{{ asset('assets/images/logo.png') }}" alt="Logo" class="mr-2">
          <div class="text-left">
            <div class="h5 mb-0 text-primary font-weight-bold">Presensi</div>
            <small class="text-muted">Konfirmasi kata sandi untuk melanjutkan</small>
          </div>
        </a>
      </div>

      @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
      @endif

      <div class="card border-0 shadow-soft">
        <div class="card-body p-4 p-lg-4">
          <form method="POST" action="{{ route('password.confirm') }}" novalidate>
            @csrf

            <div class="form-group position-relative">
              <i data-feather="lock" class="input-icon"></i>
              <label for="password" class="small text-muted">Kata Sandi</label>
              <input id="password" type="password" name="password"
                     class="form-control pl-42 @error('password') is-invalid @enderror"
                     required autocomplete="current-password" placeholder="••••••••">
              @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <button type="submit" class="btn btn-primary btn-block">
              <i data-feather="check-circle"></i><span class="ml-1">Konfirmasi</span>
            </button>
          </form>

          <div class="d-flex justify-content-between mt-3">
            <a href="{{ url()->previous() }}" class="small text-primary">
              <i data-feather="arrow-left"></i><span class="ml-1">Kembali</span>
            </a>
            @if (Route::has('password.request'))
              <a class="small text-primary" href="{{ route('password.request') }}">Lupa kata sandi?</a>
            @endif
          </div>
        </div>
      </div>

      <div class="text-center text-muted small mt-3">
        &copy; {{ date('Y') }} Presensi — STMIK Mardira Indonesia
      </div>
    </div>
  </div>

  <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
  <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
  <script src="{{ asset('assets/js/feather.min.js') }}"></script>
  <script> if (window.feather) feather.replace(); </script>
</body>
</html>
