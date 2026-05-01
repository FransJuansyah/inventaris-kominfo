@extends('layouts.app')

@section('title', 'Data Pegawai')
@section('page-title', 'Data Pegawai')

@section('breadcrumb')
    <li class="breadcrumb-item active">Data Pegawai</li>
@endsection

@section('content')

{{-- Statistik --}}
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3" data-animate="fade-in-up">
        <div class="small-box" style="background: linear-gradient(135deg, rgba(6,182,212,0.15), rgba(12,74,110,0.15)); border: 1px solid rgba(6,182,212,0.2); border-radius:12px;">
            <div class="inner">
                <h3 style="color: var(--primary-light);">48</h3>
                <p style="color: var(--text-secondary);">Total Pegawai</p>
            </div>
            <div class="icon"><i class="fas fa-users"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3" data-animate="fade-in-up">
        <div class="small-box" style="background: linear-gradient(135deg, rgba(16,185,129,0.15), rgba(5,150,105,0.15)); border: 1px solid rgba(16,185,129,0.2); border-radius:12px;">
            <div class="inner">
                <h3 style="color: #6ee7b7;">42</h3>
                <p style="color: var(--text-secondary);">Pegawai Aktif</p>
            </div>
            <div class="icon"><i class="fas fa-user-check"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3" data-animate="fade-in-up">
        <div class="small-box" style="background: linear-gradient(135deg, rgba(245,158,11,0.15), rgba(217,119,6,0.15)); border: 1px solid rgba(245,158,11,0.2); border-radius:12px;">
            <div class="inner">
                <h3 style="color: #fcd34d;">10</h3>
                <p style="color: var(--text-secondary);">Sedang Meminjam</p>
            </div>
            <div class="icon"><i class="fas fa-user-clock"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3" data-animate="fade-in-up">
        <div class="small-box" style="background: linear-gradient(135deg, rgba(59,130,246,0.15), rgba(37,99,235,0.15)); border: 1px solid rgba(59,130,246,0.2); border-radius:12px;">
            <div class="inner">
                <h3 style="color: #93c5fd;">5</h3>
                <p style="color: var(--text-secondary);">Bidang / Seksi</p>
            </div>
            <div class="icon"><i class="fas fa-sitemap"></i></div>
        </div>
    </div>
</div>

{{-- Tabel --}}
<div class="card" data-animate="fade-in-up">
    <div class="card-header bg-primary d-flex justify-content-between align-items-center">
        <h3 class="card-title text-white mb-0">
            <i class="fas fa-users mr-2"></i>Daftar Pegawai
        </h3>
        <a href="{{ route('pegawai.create') }}" class="btn btn-sm btn-light">
            <i class="fas fa-plus mr-1"></i> Tambah Pegawai
        </a>
    </div>

    {{-- Filter --}}
    <div class="card-body border-bottom pb-3" style="background: rgba(6,182,212,0.03);">
        <div class="row align-items-end">
            <div class="col-lg-4 col-md-6 col-12 mb-2 mb-lg-0">
                <label style="font-size:12px; color: var(--text-secondary);">Bidang / Seksi</label>
                <select class="form-control form-control-sm" id="filterBidang">
                    <option value="">-- Semua Bidang --</option>
                    <option>Sekretariat</option>
                    <option>Bidang Infrastruktur</option>
                    <option>Bidang Aplikasi</option>
                    <option>Bidang Statistik</option>
                    <option>Bidang Persandian</option>
                </select>
            </div>
            <div class="col-lg-4 col-md-6 col-12 mb-2 mb-lg-0">
                <label style="font-size:12px; color: var(--text-secondary);">Status Peminjaman</label>
                <select class="form-control form-control-sm" id="filterPeminjaman">
                    <option value="">-- Semua Status --</option>
                    <option>Meminjam</option>
                    <option>Tidak Meminjam</option>
                </select>
            </div>
            <div class="col-lg-4 col-md-6 col-12">
                <button class="btn btn-sm btn-secondary btn-block" onclick="resetFilter()">
                    <i class="fas fa-undo mr-1"></i> Reset Filter
                </button>
            </div>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table id="tabelPegawai" class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width:45px; font-size:12px; padding:14px 12px;">#</th>
                        <th style="font-size:12px;">NIP</th>
                        <th style="font-size:12px;">Nama Pegawai</th>
                        <th style="font-size:12px;">Jabatan</th>
                        <th style="font-size:12px;">Bidang / Seksi</th>
                        <th style="font-size:12px;">No. HP</th>
                        <th style="font-size:12px; text-align:center;">Peminjaman</th>
                        <th style="font-size:12px; text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $pegawai = [
                            ['197805102003121004','Budi Santoso, S.Kom','Kepala Dinas','Sekretariat','081234567890','Tidak Meminjam'],
                            ['198203152006041002','Siti Rahayu, S.E.','Sekretaris','Sekretariat','081234567891','Meminjam'],
                            ['199001202015031003','Ahmad Fauzi, S.T.','Kepala Bidang','Bidang Infrastruktur','081234567892','Tidak Meminjam'],
                            ['198512102010121005','Dewi Lestari, S.Kom','Analis IT','Bidang Infrastruktur','081234567893','Meminjam'],
                            ['199205152016041006','Rudi Hartono, S.T.','Pranata Komputer','Bidang Aplikasi','081234567894','Tidak Meminjam'],
                            ['198807202012031007','Andi Wijaya, S.Kom','Kepala Bidang','Bidang Aplikasi','081234567895','Tidak Meminjam'],
                            ['199304102017121008','Maya Sari, S.Si.','Statistisi','Bidang Statistik','081234567896','Meminjam'],
                            ['198601152008041009','Hendra Kusuma, S.T.','Kepala Bidang','Bidang Statistik','081234567897','Tidak Meminjam'],
                            ['199108202018031010','Fitri Handayani, S.Kom','Pranata Sandi','Bidang Persandian','081234567898','Tidak Meminjam'],
                            ['198903102014121011','Agus Prasetyo, S.T.','Kepala Bidang','Bidang Persandian','081234567899','Meminjam'],
                        ];
                    @endphp

                    @foreach($pegawai as $i => $p)
                    <tr>
                        <td style="padding:12px;">{{ $i + 1 }}</td>
                        <td style="font-size:11px; color: var(--primary-light); font-weight:600; font-family:monospace;">{{ $p[0] }}</td>
                        <td style="font-size:13px;">
                            <div style="display:flex; align-items:center; gap:10px;">
                                <div style="width:36px; height:36px; border-radius:50%; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); display:flex; align-items:center; justify-content:center; color:white; font-size:13px; font-weight:700;">
                                    {{ strtoupper(substr($p[1], 0, 1)) }}
                                </div>
                                <span style="font-weight:600; color: var(--text-primary);">{{ $p[1] }}</span>
                            </div>
                        </td>
                        <td style="font-size:13px; color: var(--text-secondary);">{{ $p[2] }}</td>
                        <td>
                            @php
                                $warnaBidang = [
                                    'Sekretariat'          => ['secondary', 'Sekretariat'],
                                    'Bidang Infrastruktur' => ['primary', 'Bidang Infra'],
                                    'Bidang Aplikasi'      => ['info', 'Bidang App'],
                                    'Bidang Statistik'     => ['success', 'Bidang Stat'],
                                    'Bidang Persandian'    => ['warning', 'Bidang Pers'],
                                ];
                                $warna = $warnaBidang[$p[3]][0] ?? 'secondary';
                                $label = $warnaBidang[$p[3]][1] ?? $p[3];
                            @endphp
                            <span class="badge badge-{{ $warna }}" style="font-size:11px;">{{ $label }}</span>
                        </td>
                        <td style="font-size:12px; color: var(--text-secondary);">
                            <i class="fas fa-phone mr-1" style="color: var(--primary-light);"></i>{{ $p[4] }}
                        </td>
                        <td style="text-align:center;">
                            @if($p[5] == 'Meminjam')
                                <span class="badge badge-warning"><i class="fas fa-clock mr-1"></i>Meminjam</span>
                            @else
                                <span class="badge badge-success"><i class="fas fa-check mr-1"></i>Tidak</span>
                            @endif
                        </td>
                        <td style="text-align:center; white-space:nowrap;">
                            <a href="#" class="btn btn-xs" title="Detail" style="background: rgba(6,182,212,0.1); color: var(--primary-light); border-radius:6px; padding:4px 8px; font-size:11px; transition: all 0.2s;">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('pegawai.edit', 1) }}" class="btn btn-xs" title="Edit" style="background: rgba(245,158,11,0.1); color: #fcd34d; border-radius:6px; padding:4px 8px; font-size:11px; margin:0 2px; transition: all 0.2s;">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button type="button" class="btn btn-xs" title="Hapus" style="background: rgba(239,68,68,0.1); color: #fca5a5; border-radius:6px; padding:4px 8px; font-size:11px; transition: all 0.2s;" onclick="konfirmasiHapus('{{ $p[1] }}')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Hapus --}}
<div class="modal fade" id="modalHapus" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, rgba(239,68,68,0.2), rgba(185,28,28,0.2));">
                <h5 class="modal-title" style="font-size:14px; color: #fca5a5;">
                    <i class="fas fa-exclamation-triangle mr-2"></i> Konfirmasi Hapus
                </h5>
                <button type="button" class="close" data-dismiss="modal" style="color: #fca5a5;">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:13px;">
                Yakin ingin menghapus pegawai <br>
                <strong id="namaPegawaiHapus" style="color: var(--primary-light);"></strong>?
                <br><small style="color: #fca5a5; margin-top:8px; display:block;">⚠️ Data tidak dapat dikembalikan.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm" style="background: linear-gradient(135deg, #ef4444, #dc2626); color: white;">
                    <i class="fas fa-trash mr-1"></i> Hapus
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('extra-js')
<script>
    $(document).ready(function () {
        var table = $('#tabelPegawai').DataTable({
            language: { url: 'https://cdn.datatables.net/plug-ins/1.11.5/i18n/id.json' },
            pageLength: 10,
            order: [[0, 'asc']],
            columnDefs: [{ orderable: false, targets: [7] }]
        });

        $('#filterBidang').on('change', function () { table.column(4).search(this.value).draw(); });
        $('#filterPeminjaman').on('change', function () { table.column(6).search(this.value).draw(); });
    });

    function resetFilter() {
        $('#filterBidang, #filterPeminjaman').val('');
        $('#tabelPegawai').DataTable().search('').columns().search('').draw();
    }

    function konfirmasiHapus(nama) {
        $('#namaPegawaiHapus').text(nama);
        $('#modalHapus').modal('show');
    }
</script>
@endsection