@extends('layouts.app')

@section('title', 'Tambah Perangkat')
@section('page-title', 'Tambah Perangkat')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('perangkat.index') }}">Data Perangkat</a></li>
    <li class="breadcrumb-item active">Tambah Perangkat</li>
@endsection

@section('content')

<div class="row">
    <div class="col-lg-8 col-md-12" data-animate="fade-in-up">
        <div class="card">
            <div class="card-header bg-primary">
                <h3 class="card-title text-white mb-0">
                    <i class="fas fa-plus-circle mr-2"></i>Formulir Tambah Perangkat
                </h3>
            </div>
            <div class="card-body">
                <form action="#" method="POST">
                    @csrf

                    {{-- Nama Perangkat --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Nama Perangkat <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9">
                            <input type="text" name="nama_perangkat" class="form-control form-control-sm"
                                   placeholder="Contoh: Laptop Dell Latitude 5420" required autofocus>
                        </div>
                    </div>

                    {{-- Kategori --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Kategori <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9">
                            <select name="kategori" id="selectKategori" class="form-control form-control-sm" required>
                                <option value="">-- Pilih Kategori --</option>
                                <option value="Laptop / Komputer">Laptop / Komputer</option>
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
                            <input type="text" name="merk" class="form-control form-control-sm"
                                   placeholder="Contoh: Dell, HP, Canon">
                        </div>
                    </div>

                    {{-- Tipe / Model --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Tipe / Model <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9">
                            <input type="text" name="tipe" class="form-control form-control-sm"
                                   placeholder="Contoh: Latitude 5420">
                        </div>
                    </div>

                    {{-- Nomor Seri --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Nomor Seri
                        </label>
                        <div class="col-sm-9">
                            <input type="text" name="nomor_seri" class="form-control form-control-sm"
                                   placeholder="Nomor seri perangkat">
                        </div>
                    </div>

                    {{-- Tahun Pengadaan --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Tahun Pengadaan <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9">
                            <select name="tahun_pengadaan" class="form-control form-control-sm" required>
                                <option value="">-- Pilih Tahun --</option>
                                @for($y = 2022; $y >= 2015; $y--)
                                    <option value="{{ $y }}">{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>

                    {{-- Harga Pengadaan --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Harga Pengadaan
                        </label>
                        <div class="col-sm-9">
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" style="background: var(--primary); color:white; border:none;">
                                        Rp
                                    </span>
                                </div>
                                <input type="text" name="harga" id="inputHarga" class="form-control"
                                       placeholder="0">
                            </div>
                        </div>
                    </div>

                    {{-- Lokasi / Ruangan --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Lokasi / Ruangan
                        </label>
                        <div class="col-sm-9">
                            <input type="text" name="lokasi" class="form-control form-control-sm"
                                   placeholder="Contoh: Ruang Server Lt. 2">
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

                    {{-- Keterangan --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label" style="color: var(--text-primary); font-weight:600;">
                            Keterangan
                        </label>
                        <div class="col-sm-9">
                            <textarea name="keterangan" class="form-control form-control-sm"
                                      rows="3" placeholder="Catatan tambahan..."></textarea>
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
                    <i class="fas fa-info-circle mr-2"></i>Panduan Pengisian
                </h3>
            </div>
            <div class="card-body" style="font-size:13px;">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2" style="color: var(--text-secondary);">
                        <i class="fas fa-check mr-2" style="color: var(--primary-light);"></i>
                        Kode otomatis dibuat sistem
                    </li>
                    <li class="mb-2" style="color: var(--text-secondary);">
                        <i class="fas fa-check mr-2" style="color: var(--primary-light);"></i>
                        Field <span class="text-danger">*</span> wajib diisi
                    </li>
                    <li class="mb-2" style="color: var(--text-secondary);">
                        <i class="fas fa-check mr-2" style="color: var(--primary-light);"></i>
                        Nomor seri di label fisik
                    </li>
                    <li style="color: var(--text-secondary);">
                        <i class="fas fa-check mr-2" style="color: var(--primary-light);"></i>
                        Kondisi diisi saat ini
                    </li>
                </ul>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header" style="background: rgba(6,182,212,0.1);">
                <h3 class="card-title mb-0" style="color: var(--primary-light);">
                    <i class="fas fa-tags mr-2"></i>Kategori
                </h3>
            </div>
            <div class="card-body p-0">
                @php
                    $kategoriList = [
                        ['fa-laptop',        'Laptop / Komputer', '65'],
                        ['fa-print',         'Printer & Scanner', '32'],
                        ['fa-network-wired', 'Jaringan',          '25'],
                        ['fa-film',          'Proyektor',         '12'],
                        ['fa-plug',          'UPS / Stabilizer',  '8'],
                    ];
                @endphp
                <ul class="list-group list-group-flush">
                    @foreach($kategoriList as $kat)
                    <li class="list-group-item d-flex justify-content-between align-items-center"
                        style="padding:10px 16px; cursor:pointer; background: transparent; border-color: rgba(6,182,212,0.1); transition: all 0.2s;"
                        onmouseover="this.style.background='rgba(6,182,212,0.05)'; this.style.paddingLeft='20px';"
                        onmouseout="this.style.background='transparent'; this.style.paddingLeft='16px';"
                        onclick="$('#selectKategori').val('{{ $kat[1] }}')">
                        <span style="color: var(--text-secondary); font-size:12px;">
                            <i class="fas {{ $kat[0] }} mr-2" style="color: var(--primary-light);"></i>
                            {{ $kat[1] }}
                        </span>
                        <span class="badge badge-primary">{{ $kat[2] }}</span>
                    </li>
                    @endforeach
                </ul>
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