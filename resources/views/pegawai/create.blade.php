@extends('layouts.app')

@section('title', 'Tambah Pegawai')
@section('page-title', 'Tambah Pegawai')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('pegawai.index') }}">Data Pegawai</a></li>
    <li class="breadcrumb-item active">Tambah Pegawai</li>
@endsection

@section('content')

<div class="row">
    <div class="col-lg-8 col-md-12" data-animate="fade-in-up">
        <div class="card">
            <div class="card-header bg-primary">
                <h3 class="card-title text-white mb-0">
                    <i class="fas fa-user-plus mr-2"></i>Formulir Tambah Pegawai
                </h3>
            </div>
            <div class="card-body">
                <form action="#" method="POST">
                    @csrf

                    {{-- NIP --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            NIP <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9">
                            <input type="text" name="nip" class="form-control form-control-sm"
                                   placeholder="Contoh: 197805102003121004" maxlength="18" required autofocus>
                            <small style="color: var(--text-secondary);">18 digit Nomor Induk Pegawai.</small>
                        </div>
                    </div>

                    {{-- Nama Lengkap --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Nama Lengkap <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9">
                            <input type="text" name="nama" class="form-control form-control-sm"
                                   placeholder="Contoh: Budi Santoso, S.Kom" required>
                        </div>
                    </div>

                    {{-- Jenis Kelamin --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Jenis Kelamin <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9 pt-1">
                            <div style="display:flex; gap:24px;">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="lakiLaki" name="jenis_kelamin"
                                           class="custom-control-input" value="Laki-laki" checked>
                                    <label class="custom-control-label" for="lakiLaki" style="font-size:13px; color: var(--text-secondary); font-weight:500;">
                                        <i class="fas fa-mars mr-1" style="color: #60a5fa;"></i> Laki-laki
                                    </label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="perempuan" name="jenis_kelamin"
                                           class="custom-control-input" value="Perempuan">
                                    <label class="custom-control-label" for="perempuan" style="font-size:13px; color: var(--text-secondary); font-weight:500;">
                                        <i class="fas fa-venus mr-1" style="color: #f472b6;"></i> Perempuan
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Jabatan --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Jabatan <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9">
                            <input type="text" name="jabatan" class="form-control form-control-sm"
                                   placeholder="Contoh: Kepala Bidang, Pranata Komputer" required>
                        </div>
                    </div>

                    {{-- Bidang --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Bidang / Seksi <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9">
                            <select name="bidang" class="form-control form-control-sm" required>
                                <option value="">-- Pilih Bidang --</option>
                                <option value="Sekretariat">Sekretariat</option>
                                <option value="Bidang Infrastruktur">Bidang Infrastruktur</option>
                                <option value="Bidang Aplikasi">Bidang Aplikasi</option>
                                <option value="Bidang Statistik">Bidang Statistik</option>
                                <option value="Bidang Persandian">Bidang Persandian</option>
                            </select>
                        </div>
                    </div>

                    {{-- Golongan --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Golongan
                        </label>
                        <div class="col-sm-9">
                            <select name="golongan" class="form-control form-control-sm">
                                <option value="">-- Pilih Golongan --</option>
                                <optgroup label="Golongan II">
                                    <option>II/a</option><option>II/b</option>
                                    <option>II/c</option><option>II/d</option>
                                </optgroup>
                                <optgroup label="Golongan III">
                                    <option>III/a</option><option>III/b</option>
                                    <option>III/c</option><option>III/d</option>
                                </optgroup>
                                <optgroup label="Golongan IV">
                                    <option>IV/a</option><option>IV/b</option><option>IV/c</option>
                                </optgroup>
                            </select>
                        </div>
                    </div>

                    {{-- No. HP --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            No. HP <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9">
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" style="background: var(--primary); color:white; border:none;">
                                        <i class="fas fa-phone"></i>
                                    </span>
                                </div>
                                <input type="text" name="no_hp" class="form-control"
                                       placeholder="Contoh: 081234567890" required>
                            </div>
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Email
                        </label>
                        <div class="col-sm-9">
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" style="background: var(--primary); color:white; border:none;">
                                        <i class="fas fa-envelope"></i>
                                    </span>
                                </div>
                                <input type="email" name="email" class="form-control"
                                       placeholder="Contoh: budi@kominfo.go.id">
                            </div>
                        </div>
                    </div>

                    {{-- Alamat --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Alamat
                        </label>
                        <div class="col-sm-9">
                            <textarea name="alamat" class="form-control form-control-sm" rows="2"
                                      placeholder="Alamat lengkap pegawai..."></textarea>
                        </div>
                    </div>

                    {{-- Keterangan --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Keterangan
                        </label>
                        <div class="col-sm-9">
                            <textarea name="keterangan" class="form-control form-control-sm" rows="2"
                                      placeholder="Catatan tambahan (opsional)..."></textarea>
                        </div>
                    </div>

                    {{-- Tombol --}}
                    <div class="form-group row mb-0">
                        <div class="col-sm-9 offset-sm-3">
                            <button type="submit" class="btn btn-sm mr-2" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: white; font-weight:600;">
                                <i class="fas fa-save mr-1"></i> Simpan
                            </button>
                            <button type="reset" class="btn btn-sm btn-secondary mr-2">
                                <i class="fas fa-undo mr-1"></i> Reset
                            </button>
                            <a href="{{ route('pegawai.index') }}" class="btn btn-sm btn-secondary">
                                <i class="fas fa-arrow-left mr-1"></i> Kembali
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="col-lg-4 col-md-12" data-animate="fade-in-up">
        <div class="card">
            <div class="card-header" style="background: rgba(6,182,212,0.1);">
                <h3 class="card-title mb-0" style="color: var(--primary-light);">
                    <i class="fas fa-info-circle mr-2"></i>Panduan
                </h3>
            </div>
            <div class="card-body" style="font-size:13px;">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2" style="color: var(--text-secondary);">
                        <i class="fas fa-check mr-2" style="color: var(--primary-light);"></i>
                        NIP 18 digit
                    </li>
                    <li class="mb-2" style="color: var(--text-secondary);">
                        <i class="fas fa-check mr-2" style="color: var(--primary-light);"></i>
                        Field <span class="text-danger">*</span> wajib diisi
                    </li>
                    <li class="mb-2" style="color: var(--text-secondary);">
                        <i class="fas fa-check mr-2" style="color: var(--primary-light);"></i>
                        Nama + gelar akademik
                    </li>
                    <li style="color: var(--text-secondary);">
                        <i class="fas fa-check mr-2" style="color: var(--primary-light);"></i>
                        No. HP harus aktif
                    </li>
                </ul>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header" style="background: rgba(6,182,212,0.1);">
                <h3 class="card-title mb-0" style="color: var(--primary-light);">
                    <i class="fas fa-sitemap mr-2"></i>Struktur Bidang
                </h3>
            </div>
            <div class="card-body p-0">
                @php
                    $bidangList = [
                        ['secondary', 'Sekretariat',          '8'],
                        ['primary',   'Bidang Infrastruktur', '12'],
                        ['info',      'Bidang Aplikasi',      '10'],
                        ['success',   'Bidang Statistik',     '9'],
                        ['warning',   'Bidang Persandian',    '9'],
                    ];
                @endphp
                <ul class="list-group list-group-flush">
                    @foreach($bidangList as $b)
                    <li class="list-group-item d-flex justify-content-between align-items-center"
                        style="padding:10px 16px; background: transparent; border-color: rgba(6,182,212,0.1); font-size:12px;">
                        <span style="color: var(--text-secondary);">
                            <i class="fas fa-circle mr-2 text-{{ $b[0] }}" style="font-size:8px;"></i>
                            {{ $b[1] }}
                        </span>
                        <span class="badge badge-{{ $b[0] }} badge-pill">{{ $b[2] }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

@endsection