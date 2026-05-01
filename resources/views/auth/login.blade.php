<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Sistem Inventaris Perangkat IT</title>

    {{-- Google Font --}}
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}">

    {{-- AdminLTE --}}
    <link rel="stylesheet" href="{{ asset('vendor/adminlte/dist/css/adminlte.min.css') }}">

    <style>
        body {
            background: linear-gradient(135deg, #1a3a5c 0%, #2d6a9f 100%);
            min-height: 100vh;
        }
        .login-box {
            margin-top: 0;
        }
        .card-header {
            background: linear-gradient(135deg, #1a3a5c, #2d6a9f);
            padding: 25px 20px;
        }
        .logo-instansi {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }
        .logo-instansi img {
            width: 60px;
            height: 60px;
            object-fit: contain;
        }
        .logo-instansi .teks-instansi {
            text-align: left;
            color: white;
        }
        .logo-instansi .teks-instansi h5 {
            margin: 0;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            opacity: 0.85;
        }
        .logo-instansi .teks-instansi h4 {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
        }
        .judul-sistem {
            text-align: center;
            color: white;
            margin-top: 14px;
        }
        .judul-sistem h3 {
            font-size: 16px;
            font-weight: 700;
            margin: 0;
            letter-spacing: 0.3px;
        }
        .judul-sistem p {
            font-size: 12px;
            opacity: 0.8;
            margin: 3px 0 0;
        }
        .divider-header {
            border: 0;
            border-top: 1px solid rgba(255,255,255,0.25);
            margin: 14px 0 0;
        }
        .card-body {
            padding: 30px 35px;
        }
        .input-group-text {
            background-color: #1a3a5c;
            color: white;
            border-color: #ced4da;
        }
        .btn-login {
            background: linear-gradient(135deg, #1a3a5c, #2d6a9f);
            border: none;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #163354, #255e8e);
        }
        .card {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }
        .footer-text {
            color: rgba(255,255,255,0.6);
            font-size: 12px;
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body class="hold-transition d-flex align-items-center justify-content-center">
<div class="login-box" style="width: 400px;">

    <div class="card">
        {{-- Header Instansi --}}
        <div class="card-header">
            <div class="logo-instansi">
                {{-- Ganti src dengan logo Kominfo / Pemda setempat --}}
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/2f/Garuda_Pancasila.svg/120px-Garuda_Pancasila.svg.png"
                     alt="Logo">
                <div class="teks-instansi">
                    <h5>Dinas Komunikasi dan Informatika</h5>
                    <h4>Pemerintah Kota / Kabupaten</h4>
                </div>
            </div>
            <hr class="divider-header">
            <div class="judul-sistem">
                <h3>Sistem Inventaris Perangkat IT</h3>
                <p>Silakan masuk untuk melanjutkan</p>
            </div>
        </div>

        {{-- Form Login --}}
        <div class="card-body">

            {{-- Tampilkan error jika ada --}}
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle mr-1"></i>
                    {{ $errors->first() }}
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                {{-- Username --}}
                <div class="input-group mb-3">
                    <input type="text"
                           name="username"
                           class="form-control @error('username') is-invalid @enderror"
                           placeholder="Username"
                           value="{{ old('username') }}"
                           required autofocus>
                    <div class="input-group-append">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                    </div>
                    @error('username')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="input-group mb-3">
                    <input type="password"
                           name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Password"
                           required>
                    <div class="input-group-append">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    </div>
                    @error('password')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Remember Me --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="icheck-primary">
                        <input type="checkbox" name="remember" id="remember">
                        <label for="remember" style="cursor:pointer; font-size:13px;">
                            Ingat Saya
                        </label>
                    </div>
                </div>

                {{-- Tombol Login --}}
                <button type="submit" class="btn btn-login btn-block text-white">
                    <i class="fas fa-sign-in-alt mr-1"></i> MASUK
                </button>

            </form>
        </div>
        {{-- /.card-body --}}
    </div>
    {{-- /.card --}}

    <p class="footer-text">
        &copy; {{ date('Y') }} Dinas Kominfo &mdash; Sistem Inventaris Perangkat IT
    </p>

</div>

{{-- jQuery --}}
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
{{-- Bootstrap 4 --}}
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
{{-- AdminLTE --}}
<script src="{{ asset('vendor/adminlte/dist/js/adminlte.min.js') }}"></script>
</body>
</html>