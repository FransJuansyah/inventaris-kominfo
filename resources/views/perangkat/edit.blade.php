@extends('layouts.app')

@section('title', 'Edit Perangkat')
@section('page-title', 'Edit Perangkat')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('perangkat.index') }}">Data Perangkat</a></li>
    <li class="breadcrumb-item active">Edit Perangkat</li>
@endsection

@section('content')

<div class="row">
    <div class="col-lg-8 col-md-12" data-animate="fade-in-up">
        <div class="card">
            <div class="card-header bg-primary">
                <h3 class="card-title text-white mb-0">
                    <i class="fas fa-edit mr-2"></i>Formulir Edit Perangkat
                </h3>
            </div>
            <div class="card-body">
                <form action="#" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Kode Perangkat (Readonly) --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Kode Perangkat
                        </label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control form-control-sm"
                                   value="PRG-001" readonly
                                   style="background: rgba(6,182,212,0.05); color: var(--primary-light); font-weight:600;">
                            <small style="color: var(--text-secondary);">Kode tidak dapat diubah.</small>
                        </div>
                    </div>

                    {{-- Nama Perangkat --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Nama Perangkat <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9">
                            <input type="text" name="nama_perangkat" class="form-control form-control-sm"
                                   value="Laptop Dell Latitude 5420" required>
                        </div>
                    </div>

                    {{-- Kategori --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Kategori <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9">
                            <select name="kategori" class="form-control form-control-sm" required>
                                <option>-- Pilih Kategori --</option>
                                <option value="Laptop / Komputer" selected>Laptop / Komputer</option>
                                <option value="Printer & Scanner">Printer & Scanner</option>
                                <option value="Jaringan">Jaringan</option>
                                <option value="Proyektor">Proyektor</option>
                                <option value="UPS / Stabilizer">UPS / Stabilizer</option>
                            </select>
                        </div>
                    </div>

                    {{-- Merk --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Merk <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9">
                            <input type="text" name="merk" class="form-control form-control-sm" value="Dell">
                        </div>
                    </div>

                    {{-- Tipe --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Tipe / Model <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9">
                            <input type="text" name="tipe" class="form-control form-control-sm" value="Latitude 5420">
                        </div>
                    </div>

                    {{-- Nomor Seri --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Nomor Seri
                        </label>
                        <div class="col-sm-9">
                            <input type="text" name="nomor_seri" class="form-control form-control-sm"
                                   value="SN-DLL-2021-00123">
                        </div>
                    </div>

                    {{-- Tahun --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Tahun Pengadaan <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9">
                            <select name="tahun_pengadaan" class="form-control form-control-sm" required>
                                <option>-- Pilih Tahun --</option>
                                @for($y = 2022; $y >= 2015; $y--)
                                    <option value="{{ $y }}" {{ $y == 2021 ? 'selected' : '' }}>{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>

                    {{-- Harga --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Harga Pengadaan
                        </label>
                        <div class="col-sm-9">
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" style="background: var(--primary); color:white; border:none;">Rp</span>
                                </div>
                                <input type="text" name="harga" id="inputHarga" class="form-control" value="12.500.000">
                            </div>
                        </div>
                    </div>

                    {{-- Lokasi --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Lokasi / Ruangan
                        </label>
                        <div class="col-sm-9">
                            <input type="text" name="lokasi" class="form-control form-control-sm" value="Ruang Server Lt. 2">
                        </div>
                    </div>

                    {{-- Kondisi --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Kondisi <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9 pt-1">
                            <div class="d-flex" style="gap:20px;">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="kondisiBaik" name="kondisi"
                                           class="custom-control-input" value="Baik" checked>
                                    <label class="custom-control-label" for="kondisiBaik" style="font-size:13px; color: #6ee7b7; font-weight:500;">
                                        <i class="fas fa-check-circle mr-1"></i> Baik
                                    </label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="kondisiRingan" name="kondisi"
                                           class="custom-control-input" value="Rusak Ringan">
                                    <label class="custom-control-label" for="kondisiRingan" style="font-size:13px; color: #fcd34d; font-weight:500;">
                                        <i class="fas fa-exclamation-circle mr-1"></i> Rusak Ringan
                                    </label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="kondisiBerat" name="kondisi"
                                           class="custom-control-input" value="Rusak Berat">
                                    <label class="custom-control-label" for="kondisiBerat" style="font-size:13px; color: #fca5a5; font-weight:500;">
                                        <i class="fas fa-times-circle mr-1"></i> Rusak Berat
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Status <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9">
                            <select name="status" class="form-control form-control-sm" required>
                                <option value="Tersedia" selected>Tersedia</option>
                                <option value="Dipinjam">Dipinjam</option>
                                <option value="Perbaikan">Perbaikan</option>
                            </select>
                        </div>
                    </div>

                    {{-- Keterangan --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Keterangan
                        </label>
                        <div class="col-sm-9">
                            <textarea name="keterangan" class="form-control form-control-sm" rows="3">Unit dalam kondisi normal, sudah terinstal Windows 11.</textarea>
                        </div>
                    </div>

                    {{-- Tombol --}}
                    <div class="form-group row mb-0">
                        <div class="col-sm-9 offset-sm-3">
                            <button type="submit" class="btn btn-sm mr-2" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: white; font-weight:600;">
                                <i class="fas fa-save mr-1"></i> Simpan Perubahan
                            </button>
                            <a href="{{ route('perangkat.index') }}" class="btn btn-sm btn-secondary">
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
                        ['Budi Santoso',   '10 Okt 2022', '15 Okt 2022', 'Dikembalikan'],
                        ['Siti Rahayu',    '01 Sep 2022', '05 Sep 2022', 'Dikembalikan'],
                        ['Ahmad Fauzi',    '12 Agu 2022', '20 Agu 2022', 'Dikembalikan'],
                    ];
                @endphp
                <ul class="list-group list-group-flush">
                    @foreach($riwayat as $r)
                    <li class="list-group-item" style="background: transparent; border-color: rgba(6,182,212,0.1); padding:12px 16px;">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div style="font-size:13px; font-weight:600; color: var(--text-primary);">
                                    <i class="fas fa-user-circle mr-1" style="color: var(--primary-light);"></i>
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
                    <i class="fas fa-info-circle mr-2"></i>Info Perangkat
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
                        <td style="color: var(--text-secondary); padding:6px 0;">Total Dipinjam</td>
                        <td style="color: var(--primary-light); text-align:right; font-weight:600; padding:6px 0;">3 kali</td>
                    </tr>
                    <tr style="border-top: 1px solid rgba(6,182,212,0.1);">
                        <td style="color: var(--text-secondary); padding:6px 0;">Oleh</td>
                        <td style="color: var(--primary-light); text-align:right; font-weight:600; padding:6px 0;">Admin</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

@section('extra-js')
<script>
    $('#inputHarga').on('input', function () {
        let val = this.value.replace(/\D/g, '');
        this.value = val.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    });
</script>
@endsection