<aside class="main-sidebar sidebar-dark-primary elevation-4">

    {{-- Brand --}}
    <a href="{{ route('dashboard') }}" class="brand-link">
        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/2f/Garuda_Pancasila.svg/120px-Garuda_Pancasila.svg.png"
             alt="Logo" class="brand-image" style="opacity:.95; width:40px;">
        <span class="brand-text">
            Inventaris IT<br>
            <small style="font-size:10px; font-weight:400; opacity:0.7;">Dinas Kominfo</small>
        </span>
    </a>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent"
                data-widget="treeview" role="menu" data-accordion="false">

                {{-- Dashboard --}}
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}"
                       class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                {{-- Master Data --}}
                <li class="nav-header" style="margin-top:12px;">MASTER DATA</li>

                <li class="nav-item {{ request()->routeIs('perangkat.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('perangkat.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-laptop"></i>
                        <p>
                            Data Perangkat
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('perangkat.index') }}"
                               class="nav-link {{ request()->routeIs('perangkat.index') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon" style="color: var(--primary-light); opacity:0.6;"></i>
                                <p>Semua Perangkat</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('perangkat.create') }}"
                               class="nav-link {{ request()->routeIs('perangkat.create') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon" style="color: var(--primary-light); opacity:0.6;"></i>
                                <p>Tambah Perangkat</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item {{ request()->routeIs('pegawai.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('pegawai.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-users"></i>
                        <p>
                            Data Pegawai
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('pegawai.index') }}"
                               class="nav-link {{ request()->routeIs('pegawai.index') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon" style="color: var(--primary-light); opacity:0.6;"></i>
                                <p>Semua Pegawai</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('pegawai.create') }}"
                               class="nav-link {{ request()->routeIs('pegawai.create') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon" style="color: var(--primary-light); opacity:0.6;"></i>
                                <p>Tambah Pegawai</p>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Transaksi --}}
                <li class="nav-header" style="margin-top:12px;">TRANSAKSI</li>

                <li class="nav-item {{ request()->routeIs('peminjaman.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-exchange-alt"></i>
                        <p>
                            Peminjaman
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('peminjaman.index') }}"
                               class="nav-link {{ request()->routeIs('peminjaman.index') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon" style="color: var(--primary-light); opacity:0.6;"></i>
                                <p>Daftar Peminjaman</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('peminjaman.create') }}"
                               class="nav-link {{ request()->routeIs('peminjaman.create') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon" style="color: var(--primary-light); opacity:0.6;"></i>
                                <p>Buat Peminjaman</p>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Laporan --}}
                <li class="nav-header" style="margin-top:12px;">LAPORAN</li>

                <li class="nav-item">
                    <a href="{{ route('laporan.index') }}"
                       class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-file-alt"></i>
                        <p>Laporan</p>
                    </a>
                </li>

                {{-- Pengaturan --}}
                <li class="nav-header" style="margin-top:12px;">PENGATURAN</li>

                <li class="nav-item">
                    <a href="{{ route('user.index') }}"
                       class="nav-link {{ request()->routeIs('user.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user-shield"></i>
                        <p>Manajemen User</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</aside>