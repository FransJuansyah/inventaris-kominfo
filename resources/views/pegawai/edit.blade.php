@extends('layouts.app')

@section('title', 'Edit Pegawai')
@section('page-title', 'Edit Pegawai')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('pegawai.index') }}">Data Pegawai</a></li>
    <li class="breadcrumb-item active">Edit Pegawai</li>
@endsection

@section('content')

<div class="row">
    <div class="col-lg-8 col-md-12" data-animate="fade-in-up">
        <div class="card">
            <div class="card-header bg-primary">
                <h3 class="card-title text-white mb-0">
                    <i class="fas fa-user-edit mr-2"></i>Formulir Edit Pegawai
                </h3>
            </div>
            <div class="card-body">
                <form action="#" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- NIP (Readonly) --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            NIP
                        </label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control form-control-sm"
                                   value="197805102003121004" readonly
                                   style="background: rgba(6,182,212,0.05); color: var(--primary-light); font-weight:600;">
                            <small style="color: var(--text-secondary);">NIP tidak dapat diubah.</small>
                        </div>
                    </div>

                    {{-- Nama Lengkap --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Nama Lengkap <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9">
                            <input type="text" name="nama" class="form-control form-control-sm"
                                   value="Budi Santoso, S.Kom" required>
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
                                   value="Kepala Dinas" required>
                        </div>
                    </div>

                    {{-- Bidang --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Bidang / Seksi <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9">
                            <select name="bidang" class="form-control form-control-sm" required>
                                <option>-- Pilih Bidang --</option>
                                <option value="Sekretariat" selected>Sekretariat</option>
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
                                <option>-- Pilih Golongan --</option>
                                <optgroup label="Golongan II">
                                    <option>II/a</option><option>II/b</option>
                                    <option>II/c</option><option>II/d</option>
                                </optgroup>
                                <optgroup label="Golongan III">
                                    <option>III/a</option><option>III/b</option>
                                    <option>III/c</option><option>III/d</option>
                                </optgroup>
                                <optgroup label="Golongan IV">
                                    <option selected>IV/a</option><option>IV/b</option><option>IV/c</option>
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
                                       value="081234567890" required>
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
                                       value="budi@kominfo.go.id">
                            </div>
                        </div>
                    </div>

                    {{-- Alamat --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Alamat
                        </label>
                        <div class="col-sm-9">
                            <textarea name="alamat" class="form-control form-control-sm" rows="2">Jl. Sudirman No. 12, Kota</textarea>
                        </div>
                    </div>

                    {{-- Keterangan --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Keterangan
                        </label>
                        <div class="col-sm-9">
                            <textarea name="keterangan" class="form-control form-control-sm" rows="2">Pegawai aktif, tidak ada catatan khusus.</textarea>
                        </div>
                    </div>

                    {{-- Tombol --}}
                    <div class="form-group row mb-0">
                        <div class="col-sm-9 offset-sm-3">
                            <button type="submit" class="btn btn-sm mr-2" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: white; font-weight:600;">
                                <i class="fas fa-save mr-1"></i> Simpan Perubahan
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
                    <i class="fas fa-history mr-2"></i>Riwayat Peminjaman
                </h3>
            </div>
            <div class="card-body p-0">
                @php
                    $riwayat = [
                        ['Laptop Dell Latitude 5420', '10 Okt 2022', '15 Okt 2022', 'Dikembalikan'],
                        ['Proyektor Epson EB-X41',    '01 Sep 2022', '05 Sep 2022', 'Dikembalikan'],
                        ['Printer HP LaserJet Pro',   '12 Agu 2022', '20 Agu 2022', 'Dikembalikan'],
                    ];
                @endphp
                <ul class="list-group list-group-flush">
                    @foreach($riwayat as $r)
                    <li class="list-group-item" style="background: transparent; border-color: rgba(6,182,212,0.1); padding:12px 16px;">
                        <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                            <div>
                                <div style="font-size:13px; font-weight:600; color: var(--text-primary);">
                                    <i class="fas fa-laptop mr-1" style="color: var(--primary-light);"></i>
                                    {{ $r[0] }}
                                </div>
                                <div style="font-size:11px; color: var(--text-secondary); margin-top:4px;">
                                    {{ $r[1] }} → {{ $r[2] }}
                                </div>
                            </div>
                            <span class="badge badge-success"><i class="fas fa-check mr-1"></i>{{ $r[3] }}</span>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header" style="background: rgba(6,182,212,0.1);">
                <h3 class="card-title mb-0" style="color: var(--primary-light);">
                    <i class="fas fa-info-circle mr-2"></i>Info Pegawai
                </h3>
            </div>
            <div class="card-body" style="font-size:12px;">
                <table style="width:100%;">
                    <tr>
                        <td style="color: var(--text-secondary); padding:6px 0;">Ditambahkan</td>
                        <td style="color: var(--primary-light); text-align:right; font-weight:600; padding:6px 0;">01 Jan 2022</td>
                    </tr>
                    <tr style="border-top: 1px solid rgba(6,182,212,0.1);">
                        <td style="color: var(--text-secondary); padding:6px 0;">Diperbarui</td>
                        <td style="color: var(--primary-light); text-align:right; font-weight:600; padding:6px 0;">28 Okt 2022</td>
                    </tr>
                    <tr style="border-top: 1px solid rgba(6,182,212,0.1);">
                        <td style="color: var(--text-secondary); padding:6px 0;">Total Pinjam</td>
                        <td style="color: var(--primary-light); text-align:right; font-weight:600; padding:6px 0;">3 kali</td>
                    </tr>
                    <tr style="border-top: 1px solid rgba(6,182,212,0.1);">
                        <td style="color: var(--text-secondary); padding:6px 0;">Status</td>
                        <td style="text-align:right; padding:6px 0;">
                            <span class="badge badge-success">Aktif</span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection