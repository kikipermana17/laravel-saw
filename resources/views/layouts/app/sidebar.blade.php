<aside class="sidebar-left border-right bg-white shadow" id="leftSidebar" data-simplebar>
    <a href="#" class="btn collapseSidebar toggle-btn d-lg-none text-muted ml-2 mt-3" data-toggle="toggle">
        <i class="fe fe-x"><span class="sr-only"></span></i>
    </a>
    <nav class="vertnav navbar navbar-light">
        <!-- nav bar -->
        <div class="w-100 mb-4 d-flex">
            <a class="navbar-brand mx-auto mt-2 flex-fill text-center" href="./index.html">
<<<<<<< HEAD
                <svg version="1.1" id="logo" class="navbar-brand-img brand-sm" xmlns="http://www.w3.org/2000/svg"
                    xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 120 120"
                    xml:space="preserve">
                    <g>
                        <polygon class="st0" points="78,105 15,105 24,87 87,87 	" />
                        <polygon class="st0" points="96,69 33,69 42,51 105,51 	" />
                        <polygon class="st0" points="78,33 15,33 24,15 87,15 	" />
                    </g>
                </svg>
                <span class="ml-2 font-weight-bold sidebar-logo-text">STMIK-MI</span>
=======
                <!-- Logo baru -->
                <img src="{{ asset('assets/images/logo.png') }}" alt="STMIK Mardira Indonesia" class="navbar-brand-img brand-sm" style="max-height: 40px;">
                <span class="ml-2 font-weight-bold sidebar-logo-text">Presensi</span>
>>>>>>> 534c39ba663349d46e160d42bf6adab5b3ad6002
            </a>
        </div>
        @auth
            <ul class="navbar-nav flex-fill w-100 mb-2">
                <!-- Dashboard -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">
                        <i class="fe fe-home fe-16"></i>
                        <span class="ml-3 item-text">Dashboard</span>
                    </a>
                </li>

                <!-- Absensi -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('absensi.index') }}">
                        <i class="fe fe-user-check fe-16"></i>
                        <span class="ml-3 item-text">Presensi</span>
                    </a>
                </li>

                <!-- Pengajuan Cuti -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('cuti.index') }}">
                        <i class="fe fe-calendar fe-16"></i>
                        <span class="ml-3 item-text">Pengajuan Cuti</span>
                    </a>
                </li>

                @if (Auth::user()->role == 'admin')
                    <!-- Menu Admin -->
                    <li class="nav-item">
                        <p class="text-muted nav-heading mt-4 mb-1 px-3">
                            <span>Data Master</span>
                        </p>
                    </li>

                    <!-- Karyawan -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('karyawan.index') }}">
                            <i class="fe fe-users fe-16"></i>
                            <span class="ml-3 item-text">Karyawan</span>
                        </a>
                    </li>

                    <!-- Kriteria -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('kriteria.index') }}">
                            <i class="fe fe-list fe-16"></i>
                            <span class="ml-3 item-text">Kriteria</span>
                        </a>
                    </li>

                    <!-- Lokasi Absen -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('lokasi-absen.index') }}">
                            <i class="fe fe-map-pin fe-16"></i>
                            <span class="ml-3 item-text">Lokasi</span>
                        </a>
                    </li>
                @endif

                @if (Auth::user()->role == 'admin' || Auth::user()->role == 'manager')
                    <!-- Kinerja & Penilaian -->
                    <li class="nav-item">
                        <p class="text-muted nav-heading mt-4 mb-1 px-3">
                            <span>Penilaian</span>
                        </p>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('absensi.manual.index') }}" class="nav-link">
                            <i class="fe fe-edit fe-16"></i>
                            <span class="ml-3 item-text">Presensi Manual</span>
                        </a>
                    </li>

                    <!-- Karyawan Terbaik -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('saw.index') }}">
                            <i class="fe fe-star fe-16"></i>
                            <span class="ml-3 item-text">Karyawan Terbaik</span>
                        </a>
                    </li>
                @endif

                @if (Auth::user()->role == 'admin' || Auth::user()->role == 'manager')
                    <!-- Laporan -->
                    <li class="nav-item">
                        <p class="text-muted nav-heading mt-4 mb-1 px-3">
                            <span>Generate Laporan</span>
                        </p>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#laporan" data-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="laporan">
                            <i class="fe fe-file-text fe-16"></i>
                            <span class="ml-3 item-text">Laporan</span>
                        </a>
                        <div class="collapse" id="laporan">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a class="nav-link pl-4" href="{{ route('absensi.laporan-harian') }}">
                                        <span class="ml-1 item-text">Laporan Harian</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link pl-4" href="{{ route('absensi.laporan-bulanan') }}">
                                        <span class="ml-1 item-text">Laporan Bulanan</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endif
            </ul>

            <!-- User Info & Logout -->
            <div class="btn-box w-100 mt-4 mb-1">
                <div class="card">
                    <div class="card-body text-center">
                        <div class="d-flex justify-content-center mb-2">
                            <div class="avatar avatar-xl">
                                <img src="{{ Auth::user()->foto_url }}" alt="{{ Auth::user()->name }}"
                                    class="avatar-img rounded-circle"
                                    style="width: 80px; height: 80px; object-fit: cover; border: 3px solid #e9ecef;"
                                    onerror="this.src='{{ asset('assets/avatars/face-1.jpg') }}'">
                            </div>
                        </div>
                        <h6 class="mt-2 mb-0 font-weight-bold">{{ Auth::user()->name }}</h6>
                        <small class="text-muted d-block mb-3">{{ ucfirst(Auth::user()->role) }}</small>
                        <div class="mt-3">
                            <a href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form-sidebar').submit();"
                                class="btn btn-sm btn-outline-danger btn-block">
                                <i class="fe fe-log-out fe-12 mr-2"></i>Logout
                            </a>
                            <form id="logout-form-sidebar" action="{{ route('logout') }}" method="POST"
                                style="display: none;">
                                @csrf
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endauth
    </nav>
</aside>
