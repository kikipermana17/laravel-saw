<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="favicon.ico">
    <title>Presensi Karyawan - Login</title>
    <!-- Simple bar CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/simplebar.css') }}">
    <!-- Fonts CSS -->
    <link
        href="https://fonts.googleapis.com/css2?family=Overpass:ital,wght@0,100;0,200;0,300;0,400;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <!-- Icons CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/feather.css') }}">
    <!-- Date Range Picker CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/daterangepicker.css') }}">
    <!-- App CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/app-light.css')}}" id="lightTheme">
    <link rel="stylesheet" href="{{ asset('assets/css/app-dark.css')}}" id="darkTheme" disabled>
</head>

<body class="light">
    <div class="wrapper vh-100">
        <div class="row align-items-center h-100">
            <form class="col-lg-3 col-md-4 col-10 mx-auto text-center" method="POST" action="{{ route('login') }}">
                @csrf

                <a class="navbar-brand mx-auto mt-2 flex-fill text-center" href="{{ url('/') }}">
                    <svg version="1.1" id="logo" class="navbar-brand-img brand-md" xmlns="http://www.w3.org/2000/svg"
                        xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 120 120"
                        xml:space="preserve">
                        <g>
                            <polygon class="st0" points="78,105 15,105 24,87 87,87 	" />
                            <polygon class="st0" points="96,69 33,69 42,51 105,51 	" />
                            <polygon class="st0" points="78,33 15,33 24,15 87,15 	" />
                        </g>
                    </svg>
                </a>
                <h1 class="h6 mb-3">Sign in</h1>

                <!-- Error Messages -->
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endif

                <div class="form-group">
                    <label for="inputEmail" class="sr-only">Email address</label>
                    <input type="email" id="inputEmail" name="email"
                           class="form-control form-control-lg @error('email') is-invalid @enderror"
                           placeholder="Email address"
                           value="{{ old('email') }}"
                           required autofocus>
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="inputPassword" class="sr-only">Password</label>
                    <input type="password" id="inputPassword" name="password"
                           class="form-control form-control-lg @error('password') is-invalid @enderror"
                           placeholder="Password" required>
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="checkbox mb-3">
                    <label>
                        <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        Stay logged in
                    </label>
                </div>

                <button class="btn btn-lg btn-primary btn-block" type="submit">Let me in</button>

                @if (Route::has('password.request'))
                    <p class="mt-3 mb-0">
                        <a href="{{ route('password.request') }}" class="text-muted">
                            Forgot your password?
                        </a>
                    </p>
                @endif

                <p class="mt-5 mb-3 text-muted">© {{ date('Y') }} Presensi Karyawan</p>
            </form>
        </div>
    </div>

    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/moment.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/js/daterangepicker.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.stickOnScroll.js') }}"></script>
    <script src="{{ asset('assets/js/tinycolor-min.js') }}"></script>
    <script src="{{ asset('assets/js/config.js') }}"></script>
    <script src="{{ asset('assets/js/apps.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mode switcher
            const modeSwitcher = document.createElement('div');
            modeSwitcher.className = 'position-fixed bottom-0 end-0 m-3';
            modeSwitcher.innerHTML = `
                <button class="btn btn-sm btn-outline-secondary" id="modeSwitcher">
                    <i class="fe fe-moon"></i>
                </button>
            `;
            document.body.appendChild(modeSwitcher);

            const lightTheme = document.getElementById('lightTheme');
            const darkTheme = document.getElementById('darkTheme');
            const modeBtn = document.getElementById('modeSwitcher');
            const modeIcon = modeBtn.querySelector('i');

            // Check for saved theme or prefer color scheme
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const savedTheme = localStorage.getItem('theme');

            if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
                enableDarkMode();
            }

            modeBtn.addEventListener('click', function() {
                if (darkTheme.disabled) {
                    enableDarkMode();
                } else {
                    enableLightMode();
                }
            });

            function enableDarkMode() {
                lightTheme.disabled = true;
                darkTheme.disabled = false;
                modeIcon.className = 'fe fe-sun';
                localStorage.setItem('theme', 'dark');
                document.body.className = document.body.className.replace('light', 'dark');
            }

            function enableLightMode() {
                lightTheme.disabled = false;
                darkTheme.disabled = true;
                modeIcon.className = 'fe fe-moon';
                localStorage.setItem('theme', 'light');
                document.body.className = document.body.className.replace('dark', 'light');
            }
        });
    </script>
</body>

</html>
