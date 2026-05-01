<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    {{-- Sidebar toggle --}}
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button" style="transition: all 0.25s;">
                <i class="fas fa-bars" style="font-size:18px; color: var(--primary-light);"></i>
            </a>
        </li>
    </ul>

    {{-- Search (optional) --}}
    <div class="form-inline ml-3 d-none d-md-block">
        <div class="input-group input-group-sm" style="border-radius:8px; overflow:hidden;">
            <input class="form-control" type="text" placeholder="Cari perangkat, pegawai..."
                   style="background: rgba(6,182,212,0.1); border: 1px solid rgba(6,182,212,0.2); color: var(--text-secondary);">
            <div class="input-group-append">
                <button class="btn" type="button" style="background: var(--primary); color: white; border:none;">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>
    </div>

    {{-- Right navbar --}}
    <ul class="navbar-nav ml-auto">

        {{-- Notifikasi --}}
        <li class="nav-item dropdown mr-3">
            <a class="nav-link" data-toggle="dropdown" href="#" style="position:relative; transition: all 0.25s;">
                <i class="far fa-bell" style="font-size:18px; color: var(--text-secondary);"></i>
                <span class="badge badge-danger" style="position:absolute; top:0; right:0; font-size:10px;">3</span>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right" style="width:320px; border-radius:12px; animation: slideDown 0.3s ease;">
                <span class="dropdown-header" style="color: var(--text-primary); font-weight:600; padding:16px;">
                    <i class="fas fa-bell mr-2" style="color: var(--primary-light);"></i> Notifikasi
                </span>
                <div class="dropdown-divider" style="margin:0; background: rgba(6,182,212,0.1);"></div>
                <a href="#" class="dropdown-item" style="padding:12px 16px; border-radius:0; transition: all 0.2s;">
                    <i class="fas fa-exclamation-triangle text-warning mr-2"></i>
                    <span>2 perangkat perlu servis</span>
                    <span class="float-right text-muted" style="font-size:11px;">3 mnt</span>
                </a>
                <a href="#" class="dropdown-item" style="padding:12px 16px; border-radius:0; transition: all 0.2s;">
                    <i class="fas fa-clock text-info mr-2"></i>
                    <span>1 peminjaman jatuh tempo</span>
                    <span class="float-right text-muted" style="font-size:11px;">1 jam</span>
                </a>
                <a href="#" class="dropdown-item" style="padding:12px 16px; border-radius:0; transition: all 0.2s;">
                    <i class="fas fa-check-circle text-success mr-2"></i>
                    <span>Peminjaman dikembalikan</span>
                    <span class="float-right text-muted" style="font-size:11px;">2 jam</span>
                </a>
                <div class="dropdown-divider" style="margin:0; background: rgba(6,182,212,0.1);"></div>
                <a href="#" class="dropdown-item" style="padding:12px 16px; text-align:center; color: var(--primary-light); font-weight:600; font-size:12px; border-radius:0;">
                    <i class="fas fa-arrow-right mr-1"></i> Lihat Semua
                </a>
            </div>
        </li>

        {{-- User Dropdown --}}
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#" style="transition: all 0.25s;">
                <div style="display:inline-flex; align-items:center; gap:10px;">
                    <div style="width:32px; height:32px; border-radius:50%; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); display:flex; align-items:center; justify-content:center; color:white; font-weight:700; font-size:12px; border: 2px solid rgba(6,182,212,0.3);">
                        A
                    </div>
                    <span class="d-none d-md-inline" style="font-size:13px; font-weight:600; color: var(--text-primary);">
                        Administrator
                        <i class="fas fa-chevron-down ml-1" style="font-size:10px; color: var(--text-secondary);"></i>
                    </span>
                </div>
            </a>
            <div class="dropdown-menu dropdown-menu-right" style="border-radius:12px;">
                <div class="dropdown-item" style="background: rgba(6,182,212,0.05); border-radius:12px 12px 0 0; padding:14px;">
                    <div style="font-weight:700; font-size:13px; color: var(--text-primary);">Administrator</div>
                    <div style="font-size:11px; color: var(--text-secondary); margin-top:2px;">admin@kominfo.go.id</div>
                </div>
                <div class="dropdown-divider" style="margin:0; background: rgba(6,182,212,0.1);"></div>
                <a href="#" class="dropdown-item" style="padding:10px 16px; border-radius:0; transition: all 0.2s;">
                    <i class="fas fa-user-cog text-primary mr-2"></i> Profil Saya
                </a>
                <a href="#" class="dropdown-item" style="padding:10px 16px; border-radius:0; transition: all 0.2s;">
                    <i class="fas fa-cog text-primary mr-2"></i> Pengaturan
                </a>
                <div class="dropdown-divider" style="margin:0; background: rgba(6,182,212,0.1);"></div>
                <a href="{{ route('login') }}" class="dropdown-item" style="padding:10px 16px; border-radius:0 0 12px 12px; color: #fca5a5; transition: all 0.2s;">
                    <i class="fas fa-sign-out-alt mr-2"></i> Keluar
                </a>
            </div>
        </li>

    </ul>
</nav>

<style>
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .dropdown-item:hover {
        background: rgba(6,182,212,0.08) !important;
        transform: translateX(4px);
    }
</style>