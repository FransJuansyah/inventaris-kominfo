<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistem Inventaris IT') | Dinas Kominfo</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700&display=swap">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/adminlte/dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css">

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        :root {
            --primary: #06b6d4;
            --primary-dark: #0891b2;
            --primary-light: #22d3ee;
            --secondary: #0c4a6e;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --dark-bg: #0f172a;
            --dark-card: #1e293b;
            --dark-border: #334155;
            --text-primary: #f1f5f9;
            --text-secondary: #cbd5e1;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: linear-gradient(135deg, #0f172a 0%, #1a2a4a 100%);
            color: var(--text-primary);
            overflow-x: hidden;
        }

        /* ===== SIDEBAR MODERN ===== */
        .main-sidebar {
            background: linear-gradient(180deg, var(--dark-bg) 0%, var(--secondary) 100%) !important;
            border-right: 1px solid rgba(6, 182, 212, 0.1);
            backdrop-filter: blur(10px);
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            z-index: 900;
        }

        .brand-link {
            background: rgba(6, 182, 212, 0.05) !important;
            border: none !important;
            border-bottom: 1px solid rgba(6, 182, 212, 0.1) !important;
            padding: 16px !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .brand-link:hover {
            background: rgba(6, 182, 212, 0.1) !important;
            transform: translateX(4px);
        }

        .brand-image {
            opacity: 0.9 !important;
            filter: drop-shadow(0 0 8px rgba(6, 182, 212, 0.3));
        }

        .brand-text {
            font-size: 13px !important;
            font-weight: 700 !important;
            line-height: 1.3 !important;
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .sidebar .nav-link {
            color: var(--text-secondary) !important;
            border-radius: 8px !important;
            margin: 3px 10px !important;
            padding: 10px 14px !important;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .sidebar .nav-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 3px;
            background: linear-gradient(180deg, var(--primary-light), var(--primary));
            transform: scaleY(0);
            transform-origin: top;
            transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: var(--primary-light) !important;
            background: rgba(6, 182, 212, 0.1) !important;
            border-radius: 8px;
            transform: translateX(4px);
        }

        .sidebar .nav-link.active::before {
            transform: scaleY(1);
        }

        .sidebar .nav-link .nav-icon {
            color: var(--text-secondary) !important;
            width: 20px;
            text-align: center;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar .nav-link:hover .nav-icon,
        .sidebar .nav-link.active .nav-icon {
            color: var(--primary-light) !important;
            filter: drop-shadow(0 0 6px rgba(6, 182, 212, 0.5));
        }

        .nav-header {
            color: rgba(6, 182, 212, 0.5) !important;
            font-size: 10px !important;
            letter-spacing: 1.2px !important;
            padding: 12px 18px 6px !important;
            font-weight: 700 !important;
            text-transform: uppercase;
        }

        .nav-treeview .nav-link {
            margin-left: 18px !important;
            font-size: 12px;
        }

        /* ===== NAVBAR MODERN ===== */
        .main-header {
            background: rgba(15, 23, 42, 0.8) !important;
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(6, 182, 212, 0.1) !important;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.3);
        }

        .navbar-white {
            background: transparent !important;
        }

        .nav-link {
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .nav-link:hover {
            color: var(--primary-light) !important;
        }

        .navbar-nav .nav-item .dropdown-menu {
            background: var(--dark-card);
            border: 1px solid var(--dark-border);
            border-radius: 12px;
            backdrop-filter: blur(10px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
            margin-top: 8px;
        }

        .dropdown-item {
            color: var(--text-secondary);
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 6px;
            margin: 4px 6px;
        }

        .dropdown-item:hover {
            background: rgba(6, 182, 212, 0.1);
            color: var(--primary-light);
            transform: translateX(4px);
        }

        /* ===== CONTENT WRAPPER ===== */
        .content-wrapper {
            background: linear-gradient(135deg, #0f172a 0%, #1a2a4a 100%);
            margin-left: 250px;
        }

        .content-header {
            padding: 24px 0;
            border-bottom: 1px solid rgba(6, 182, 212, 0.05);
        }

        .content-header h1 {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin: 0;
        }

        .breadcrumb {
            background: transparent;
            padding: 0;
            margin: 0;
        }

        .breadcrumb-item a {
            color: var(--primary-light);
            text-decoration: none;
            transition: all 0.2s;
        }

        .breadcrumb-item a:hover {
            color: var(--primary);
            text-decoration: underline;
        }

        .breadcrumb-item.active {
            color: var(--text-secondary);
        }

        /* ===== CARDS GLASSMORPHISM ===== */
        .card {
            background: rgba(30, 41, 59, 0.4) !important;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(6, 182, 212, 0.1) !important;
            border-radius: 16px !important;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-4px);
            border-color: rgba(6, 182, 212, 0.2) !important;
            box-shadow: 0 12px 48px rgba(6, 182, 212, 0.15);
        }

        .card-header {
            background: linear-gradient(135deg, rgba(6, 182, 212, 0.1), rgba(12, 74, 110, 0.1)) !important;
            border-bottom: 1px solid rgba(6, 182, 212, 0.1) !important;
            padding: 20px !important;
        }

        .card-header.bg-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark)) !important;
            border: none !important;
        }

        .card-body {
            padding: 24px !important;
            color: var(--text-primary);
        }

        /* ===== INFO BOX MODERN ===== */
        .info-box {
            background: rgba(30, 41, 59, 0.4) !important;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(6, 182, 212, 0.1) !important;
            border-radius: 12px !important;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }

        .info-box:hover {
            transform: translateY(-6px);
            border-color: rgba(6, 182, 212, 0.2) !important;
            box-shadow: 0 12px 48px rgba(6, 182, 212, 0.15);
        }

        .info-box-icon {
            border-radius: 12px !important;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            background: linear-gradient(135deg, rgba(6, 182, 212, 0.2), rgba(12, 74, 110, 0.2)) !important;
        }

        .info-box-number {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .info-box-text {
            color: var(--text-secondary) !important;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .progress {
            background: rgba(6, 182, 212, 0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-bar {
            background: linear-gradient(90deg, var(--primary), var(--primary-light)) !important;
            border-radius: 10px;
            transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* ===== SMALL BOX MODERN ===== */
        .small-box {
            border-radius: 12px !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            position: relative;
            border: none !important;
        }

        .small-box::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse-glow 3s ease-in-out infinite;
        }

        .small-box:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 48px rgba(6, 182, 212, 0.25);
        }

        @keyframes pulse-glow {
            0%, 100% { transform: scale(1); opacity: 0; }
            50% { opacity: 1; }
        }

        .small-box .inner h3 {
            font-size: 32px;
            font-weight: 700;
            margin: 0;
        }

        .small-box .inner p {
            margin: 8px 0 0;
            font-size: 13px;
            font-weight: 500;
            opacity: 0.9;
        }

        .small-box .icon {
            font-size: 80px;
            opacity: 0.15;
        }

        /* ===== TABLE MODERN ===== */
        .table {
            color: var(--text-primary);
        }

        .table thead {
            background: rgba(6, 182, 212, 0.08) !important;
            border: none !important;
        }

        .table thead th {
            border: none !important;
            color: var(--primary-light) !important;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 12px !important;
        }

        .table tbody td {
            border-color: rgba(6, 182, 212, 0.05) !important;
            padding: 12px !important;
            vertical-align: middle;
        }

        .table tbody tr {
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            border-bottom: 1px solid rgba(6, 182, 212, 0.05) !important;
        }

        .table tbody tr:hover {
            background: rgba(6, 182, 212, 0.08) !important;
            transform: scale(1.01);
        }

        /* ===== BADGE MODERN ===== */
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .badge:hover {
            transform: scale(1.05);
        }

        .badge-primary {
            background: rgba(6, 182, 212, 0.2) !important;
            color: var(--primary-light) !important;
            border: 1px solid rgba(6, 182, 212, 0.4);
        }

        .badge-success {
            background: rgba(16, 185, 129, 0.2) !important;
            color: #6ee7b7 !important;
            border: 1px solid rgba(16, 185, 129, 0.4);
        }

        .badge-warning {
            background: rgba(245, 158, 11, 0.2) !important;
            color: #fcd34d !important;
            border: 1px solid rgba(245, 158, 11, 0.4);
        }

        .badge-danger {
            background: rgba(239, 68, 68, 0.2) !important;
            color: #fca5a5 !important;
            border: 1px solid rgba(239, 68, 68, 0.4);
        }

        .badge-info {
            background: rgba(59, 130, 246, 0.2) !important;
            color: #93c5fd !important;
            border: 1px solid rgba(59, 130, 246, 0.4);
        }

        .badge-secondary {
            background: rgba(71, 85, 105, 0.2) !important;
            color: #cbd5e1 !important;
            border: 1px solid rgba(71, 85, 105, 0.4);
        }

        /* ===== BUTTON MODERN ===== */
        .btn {
            border-radius: 8px;
            font-weight: 600;
            padding: 8px 16px;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn:active::before {
            width: 300px;
            height: 300px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark)) !important;
            color: white !important;
            box-shadow: 0 4px 15px rgba(6, 182, 212, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(6, 182, 212, 0.4);
        }

        .btn-secondary {
            background: rgba(71, 85, 105, 0.3);
            color: var(--text-secondary);
            border: 1px solid rgba(71, 85, 105, 0.5);
        }

        .btn-secondary:hover {
            background: rgba(71, 85, 105, 0.4);
            color: var(--text-primary);
            transform: translateY(-2px);
        }

        .btn-light {
            background: rgba(241, 245, 249, 0.15);
            color: var(--primary-light);
            border: 1px solid rgba(6, 182, 212, 0.3);
        }

        .btn-light:hover {
            background: rgba(241, 245, 249, 0.25);
            transform: translateY(-2px);
        }

        /* ===== FORM ELEMENTS ===== */
        .form-control, .form-control-sm {
            background: rgba(30, 41, 59, 0.4);
            border: 1px solid rgba(6, 182, 212, 0.2);
            color: var(--text-primary);
            border-radius: 8px;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 10px 12px;
        }

        .form-control:focus, .form-control-sm:focus {
            background: rgba(30, 41, 59, 0.6);
            border-color: var(--primary-light);
            color: var(--text-primary);
            box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.1);
        }

        .form-control::placeholder {
            color: var(--text-secondary);
            opacity: 0.6;
        }

        select.form-control, select.form-control-sm {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill='none' stroke='%2322d3ee' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3E%3C/svg%3E") !important;
            background-repeat: no-repeat;
            background-position: right 8px center;
            background-size: 16px;
            padding-right: 32px;
            appearance: none;
        }

        .input-group-text {
            background: rgba(6, 182, 212, 0.1);
            border: 1px solid rgba(6, 182, 212, 0.2);
            color: var(--primary-light);
            border-radius: 8px 0 0 8px;
        }

        /* ===== LABEL ===== */
        label {
            color: var(--text-primary);
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        /* ===== MODAL ===== */
        .modal-content {
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(6, 182, 212, 0.1);
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        }

        .modal-header {
            background: linear-gradient(135deg, rgba(6, 182, 212, 0.15), rgba(12, 74, 110, 0.15));
            border-bottom: 1px solid rgba(6, 182, 212, 0.1) !important;
            border-radius: 16px 16px 0 0;
        }

        .modal-footer {
            border-top: 1px solid rgba(6, 182, 212, 0.1) !important;
            background: transparent;
        }

        /* ===== FOOTER ===== */
        .main-footer {
            background: rgba(15, 23, 42, 0.8);
            border-top: 1px solid rgba(6, 182, 212, 0.1);
            color: var(--text-secondary);
            padding: 20px;
            margin-left: 250px;
        }

        /* ===== ANIMATIONS ===== */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.7;
            }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.6s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        .animate-slide-in-left {
            animation: slideInLeft 0.6s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        .animate-pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(6, 182, 212, 0.05);
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, var(--primary), var(--primary-dark));
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, var(--primary-light), var(--primary));
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .content-wrapper {
                margin-left: 0;
            }

            .main-sidebar {
                margin-left: -250px;
                transition: margin-left 0.3s ease;
            }

            .main-sidebar.toggled {
                margin-left: 0;
            }

            .main-footer {
                margin-left: 0;
            }

            .content-header h1 {
                font-size: 20px;
            }
        }

        @yield('extra-css')
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed" style="background: linear-gradient(135deg, #0f172a 0%, #1a2a4a 100%);">
<div class="wrapper">

    {{-- Navbar --}}
    @include('partials.navbar')

    {{-- Sidebar --}}
    @include('partials.sidebar')

    {{-- Content --}}
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0" style="animation: fadeInUp 0.6s cubic-bezier(0.4, 0, 0.2, 1);">
                            @yield('page-title', 'Dashboard')
                        </h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}">
                                    <i class="fas fa-home"></i> Home
                                </a>
                            </li>
                            @yield('breadcrumb')
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="container-fluid">
                @yield('content')
            </div>
        </div>
    </div>

    {{-- Footer --}}
    @include('partials.footer')

</div>

<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/adminlte/dist/js/adminlte.min.js') }}"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>

<script>
    // Smooth animation on page load
    $(document).ready(function() {
        $('[data-animate]').each(function(i) {
            const $el = $(this);
            const animClass = $el.data('animate');
            setTimeout(() => {
                $el.addClass('animate-' + animClass);
            }, i * 100);
        });
    });
</script>

@yield('extra-js')
</body>
</html>