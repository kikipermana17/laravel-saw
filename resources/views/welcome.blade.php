<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Sistem Presensi & Pemilihan Karyawan Terbaik berbasis SAW dengan Face Recognition">
    <meta name="author" content="">
    <title>Presensi — Presensi & SAW</title>

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Overpass:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/feather.css') }}">

    <!-- Light Theme -->
    <link rel="stylesheet" href="{{ asset('assets/css/app-light.css') }}" id="lightTheme">

    <style>
        :root {
            --primary-color: #4e73df;
            --light-bg: #f8f9fc;
            --border-radius: 0.5rem;
            --box-shadow: 0 10px 25px rgba(0, 0, 0, .08);
        }

        body {
            font-family: 'Overpass', sans-serif;
            line-height: 1.6;
        }

        .public-navbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .05);
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0, 0, 0, .03);
        }

        .shadow-soft {
            box-shadow: var(--box-shadow);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .shadow-soft:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, .12);
        }

        .hero {
            position: relative;
            overflow: hidden;
        }

        .hero .shape {
            position: absolute;
            border-radius: 50%;
            opacity: .15;
            filter: blur(40px);
            background: #fff;
        }

        .shape.s1 {
            width: 280px;
            height: 280px;
            top: -60px;
            right: -60px;
        }

        .shape.s2 {
            width: 220px;
            height: 220px;
            bottom: -50px;
            left: -50px;
        }

        .step-badge {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
        }

        .btn-pill {
            border-radius: 999px;
        }

        footer p {
            margin: 0;
        }

        .section-title {
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }

        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: var(--primary-color);
        }

        .text-center .section-title:after {
            left: 50%;
        }

        .card {
            border: none;
            transition: all 0.3s ease;
        }

        .list-group-item {
            border: none;
            padding: 12px 0;
        }

        .list-group-item:hover {
            background-color: transparent;
            color: var(--primary-color);
        }

        @media (max-width: 768px) {
            .hero h1.display-4 {
                font-size: 2.5rem;
            }
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="public-navbar navbar navbar-expand-lg navbar-light bg-white">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}" aria-label="Beranda Presensi">
                <span class="mr-2">
                    <svg width="28" height="28" viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg"
                        aria-hidden="true">
                        <g fill="currentColor" class="text-primary">
                            <polygon points="78,105 15,105 24,87 87,87" />
                            <polygon points="96,69 33,69 42,51 105,51" />
                            <polygon points="78,33 15,33 24,15 87,15" />
                        </g>
                    </svg>
                </span>
                <strong>Presensi</strong>
            </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#pubNav"
                aria-controls="pubNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div id="pubNav" class="collapse navbar-collapse">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
                    <li class="nav-item"><a class="nav-link" href="#alur">Alur</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero py-5">
        <div class="shape s1"></div>
        <div class="shape s2"></div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="display-4 font-weight-bold mb-3">Sistem Presensi &<br> Pemilihan Karyawan Terbaik </h1>
                    <p class="lead mb-4">
                        “Otomatisasikan presensi menggunakan teknologi face recognition untuk menunjang pemilihan
                        karyawan terbaik menggunakan metode simple additive weighting (<em>SAW</em>)”.
                    </p>
                    <div class="d-flex flex-wrap">
                        @guest
                            <a href="{{ route('login') }}" class="btn btn-primary btn-lg mr-3 mb-2 btn-pill">
                                <i data-feather="arrow-right-circle"></i> <span class="ml-1">Login</span>
                            </a>
                        @else
                            <a href="{{ route('absensi.create') }}" class="btn btn-light btn-lg mr-3 mb-2 btn-pill">
                                <i data-feather="check-circle"></i> <span class="ml-1">Presensi Sekarang</span>
                            </a>
                            <a href="{{ route('saw.index') }}" class="btn btn-outline-light btn-lg mb-2 btn-pill">
                                <i data-feather="award"></i> <span class="ml-1">Lihat Peringkat SAW</span>
                            </a>
                        @endguest
                    </div>
                    <div class="mt-3 text-white-50">
                        <small><i data-feather="shield"></i> Terintegrasi Face Recognition & Geofencing Lokasi</small>
                    </div>
                </div>
                <div class="col-lg-5 mt-5 mt-lg-0">
                    <div class="card shadow-soft border-0">
                        <div class="card-body p-4">
                            <h5 class="mb-3">Akses Cepat</h5>
                            <div class="list-group list-group-flush">
                                <a class="list-group-item list-group-item-action d-flex align-items-center"
                                    href="{{ route('absensi.index') }}">
                                    <i class="fe fe-user-check mr-3 text-primary"></i> Daftar Presensi
                                </a>
                                <a class="list-group-item list-group-item-action d-flex align-items-center"
                                    href="{{ route('cuti.index') }}">
                                    <i class="fe fe-calendar mr-3 text-primary"></i> Pengajuan Cuti
                                </a>
                                <a class="list-group-item list-group-item-action d-flex align-items-center"
                                    href="{{ route('saw.index') }}">
                                    <i class="fe fe-award mr-3 text-primary"></i> SAW Karyawan Terbaik
                                </a>
                                <a class="list-group-item list-group-item-action d-flex align-items-center"
                                    href="{{ route('lokasi-absen.index') }}">
                                    <i class="fe fe-map-pin mr-3 text-primary"></i> Lokasi Presensi
                                </a>
                            </div>
                            @guest
                                <div class="mt-3">
                                    <a href="{{ route('login') }}" class="btn btn-primary btn-block btn-pill">Login untuk
                                        mulai</a>
                                </div>
                            @endguest
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="tentang" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="h3 font-weight-bold section-title">Tentang</h2>
                <p class="text-muted mb-0">STMIK Mardira Indonesia</p>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-4 mb-4 mb-lg-0 text-center">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="Logo STMIK Mardira Indonesia"
                        class="img-fluid rounded" style="max-height: 220px;">
                </div>
                <div class="col-lg-8">
                    <p class="text-muted">
                        <strong>STMIK Mardira Indonesia</strong> merupakan perguruan tinggi yang berfokus pada pengembangan ilmu
                        pengetahuan dan teknologi, khususnya di bidang <strong>informatika dan komputer.</strong> Terletak di Kota
                        Bandung, Jawa Barat, kampus ini berdiri sebagai respons terhadap meningkatnya kebutuhan akan
                        tenaga ahli teknologi informasi yang kompeten, adaptif, dan profesional di tengah pesatnya
                        perkembangan era digital.
                        Selain fokus pada pendidikan, dalam menghadapi era Revolusi Industri 4.0, STMIK Mardira
                        Indonesia juga berkomitmen untuk terus berinovasi pada peningkatan kompetensi karyawan,
                        penyediaan teknologi face recognition untuk presensi, serta penerapan metode Simple Additive
                        Weighting untuk penentuan karyawan terbaik. Dengan visi menjadi perguruan tinggi unggul, kampus
                        ini berupaya menjadi pusat pengembangan inovasi di bidang teknologi informasi.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="fitur" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="h3 font-weight-bold section-title">Fitur Utama</h2>
                <p class="text-muted mb-0">Semua kebutuhan presensi dalam satu sistem.</p>
            </div>
            <div class="row">
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-soft border-0">
                        <div class="card-body">
                            <div class="feature-icon mb-3"><i class="fe fe-user-check text-primary"></i></div>
                            <h5>Presensi Wajah</h5>
                            <p class="text-muted mb-3">Deteksi wajah otomatis untuk presensi harian—cepat & akurat.</p>
                            <a href="{{ route('absensi.create') }}" class="small text-primary font-weight-bold">Mulai
                                presensi <i class="fe fe-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-soft border-0">
                        <div class="card-body">
                            <div class="feature-icon mb-3"><i class="fe fe-award text-primary"></i></div>
                            <h5>Pemilihan Terbaik (SAW)</h5>
                            <p class="text-muted mb-3">Normalisasi, pembobotan, dan penjumlahan sederhana (SAW) untuk
                                peringkat adil.</p>
                            <a href="{{ route('saw.index') }}" class="small text-primary font-weight-bold">Lihat
                                peringkat <i class="fe fe-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-soft border-0">
                        <div class="card-body">
                            <div class="feature-icon mb-3"><i class="fe fe-calendar text-primary"></i></div>
                            <h5>Pengajuan Cuti</h5>
                            <p class="text-muted mb-3">Manajemen cuti terintegrasi dalam perhitungan SAW (kriteria
                                cost).</p>
                            <a href="{{ route('cuti.index') }}" class="small text-primary font-weight-bold">Kelola
                                cuti <i class="fe fe-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-soft border-0">
                        <div class="card-body">
                            <div class="feature-icon mb-3"><i class="fe fe-map-pin text-primary"></i></div>
                            <h5>Lokasi Presensi</h5>
                            <p class="text-muted mb-3">Kunci lokasi (geofencing) saat presensi untuk menghindari
                                kecurangan.</p>
                            <a href="{{ route('lokasi-absen.index') }}"
                                class="small text-primary font-weight-bold">Atur zona <i
                                    class="fe fe-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-soft border-0">
                        <div class="card-body">
                            <div class="feature-icon mb-3"><i class="fe fe-file-text text-primary"></i></div>
                            <h5>Laporan & Ekspor</h5>
                            <p class="text-muted mb-3">Laporan harian/bulanan dengan ekspor ke Excel & PDF.</p>
                            <a href="{{ route('absensi.index') }}" class="small text-primary font-weight-bold">Buka
                                laporan <i class="fe fe-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-soft border-0">
                        <div class="card-body">
                            <div class="feature-icon mb-3"><i class="fe fe-users text-primary"></i></div>
                            <h5>Role-based Access</h5>
                            <p class="text-muted mb-3">Admin/Manager/Staf dengan menu sesuai peran & otorisasi.</p>
                            <a href="{{ route('home') }}" class="small text-primary font-weight-bold">Ke dashboard <i
                                    class="fe fe-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Workflow Section -->
    <section id="alur" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="h3 font-weight-bold section-title">Alur Kerja Singkat</h2>
                <p class="text-muted mb-0">Dari presensi hingga peringkat karyawan terbaik.</p>
            </div>
            <div class="row">
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card h-100 border-0 shadow-soft">
                        <div class="card-body d-flex">
                            <div class="step-badge bg-primary text-white mr-3">1</div>
                            <div>
                                <h6 class="mb-1">Presensi Wajah</h6>
                                <p class="text-muted mb-0">Staf melakukan presensi dengan face recognition & lokasi.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card h-100 border-0 shadow-soft">
                        <div class="card-body d-flex">
                            <div class="step-badge bg-primary text-white mr-3">2</div>
                            <div>
                                <h6 class="mb-1">Input Pengajuan Cuti (Jika ada)</h6>
                                <p class="text-muted mb-0">Data cuti ter-update berkala.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card h-100 border-0 shadow-soft">
                        <div class="card-body d-flex">
                            <div class="step-badge bg-primary text-white mr-3">3</div>
                            <div>
                                <h6 class="mb-1">Normalisasi & Bobot</h6>
                                <p class="text-muted mb-0">Sistem melakukan normalisasi dan pembobotan SAW.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card h-100 border-0 shadow-soft">
                        <div class="card-body d-flex">
                            <div class="step-badge bg-primary text-white mr-3">4</div>
                            <div>
                                <h6 class="mb-1">Peringkat Akhir</h6>
                                <p class="text-muted mb-0">Tampilkan peringkat karyawan terbaik secara objektif.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-3 text-center text-muted">
                <small>Metode SAW: skoring = Σ (bobot × nilai_ternormalisasi). Cuti diperlakukan sebagai kriteria
                    <em>cost</em>.</small>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-4 border-top bg-light">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center">
            <p class="text-muted mb-2 mb-md-0">&copy; {{ date('Y') }} Presensi. All rights reserved.</p>
            <div class="d-flex">
                <a href="#" class="text-muted mx-2"><i class="fe fe-globe"></i></a>
                <a href="#" class="text-muted mx-2"><i class="fe fe-mail"></i></a>
                <a href="#" class="text-muted mx-2"><i class="fe fe-phone"></i></a>
            </div>
        </div>
    </footer>

    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/config.js') }}"></script>
    <script src="{{ asset('assets/js/feather.min.js') }}"></script>
    <script>
        if (window.feather) feather.replace();

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>

</html>
