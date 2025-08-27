<div class="sidebar sidebar-style-2" data-background-color="dark2">
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <div class="user">
                <div class="avatar-sm float-left mr-2">
                    <img src="{{ asset('assets') }}/img/profile.jpg" alt="..." class="avatar-img rounded-circle">
                </div>
                <div class="info">
                    <a data-toggle="collapse" href="#collapseExample" aria-expanded="true">
                        <span class="text-white">
                            {{ Auth::user()->name }}
                            <span class="user-level text-white">{{ Auth::user()->role }}</span>
                            <span class="caret"></span>
                        </span>
                    </a>
                    <div class="clearfix"></div>

                    <div class="collapse in" id="collapseExample">
                        <ul class="nav">
                            <li>
                                <a href="#profile">
                                    <span class="link-collapse text-white">My Profile</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <ul class="nav nav-primary">
                <li class="nav-item">
                    <a href="{{ route('home') }}">
                        <i class="fas fa-home"></i>
                        <p class="text-white">Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('absensi.index') }}">
                        <i class="fas fa-user-check"></i>
                        <p class="text-white">Absensi</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('cuti.index') }}">
                        <i class="fas fa-calendar-plus"></i>
                        <p class="text-white">Pengajuan Cuti</p>
                    </a>
                </li>

                {{-- @if (Auth::user()->role == 'manager')
                    <li class="nav-item">
                        <a href="widgets.html">
                            <i class="fas fa-user-friends"></i>
                            <p class="text-white">Penilaian</p>
                        </a>
                    </li>
                @endif --}}

                @if (Auth::user()->role == 'admin')
                    {{-- Data Master --}}
                    <li class="nav-item">
                        <a href="{{ route('karyawan.index') }}">
                            <i class="fas fa-user-friends"></i>
                            <p class="text-white">Karyawan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('kriteria.index') }}">
                            <i class="fas fa-list"></i>
                            <p class="text-white">Kriteria</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('lokasi-absen.index') }}">
                            <i class="fas fa-map-pin"></i>
                            <p class="text-white">Lokasi</p>
                        </a>
                    </li>
                @endif

                @if (Auth::user()->role == 'admin' || Auth::user()->role == 'manager')
                    <li class="nav-item">
                        <a href="{{ route('kinerja.index') }}">
                            <i class="fas fa-address-card"></i>
                            <p class="text-white">Kinerja Karyawan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('saw.index') }}">
                            <i class="fas fa-medal"></i>
                            <p class="text-white">Karyawan Terbaik</p>
                        </a>
                    </li>
                @endif

                @if (Auth::user()->role == 'admin' || Auth::user()->role == 'manager')
                    {{-- Laporan --}}
                    <li class="nav-section">
                        <span class="sidebar-mini-icon">
                            <i class="fa fa-ellipsis-h"></i>
                        </span>
                        <h4 class="text-section text-white">Generate</h4>
                    </li>
                    <li class="nav-item">
                        <a data-toggle="collapse" href="#report">
                            <i class="fas fa-layer-group"></i>
                            <p class="text-white">Laporan</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="report">
                            <ul class="nav nav-collapse">
                                <li class="nav-item">
                                    <a href="{{ route('absensi.laporan-harian') }}">
                                        <i class="fas fa-file-signature"></i>
                                        <p class="text-white">Laporan Harian</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('absensi.laporan-bulanan') }}">
                                        <i class="fas fa-file-alt"></i>
                                        <p class="text-white">Laporan Bulanan</p>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</div>
