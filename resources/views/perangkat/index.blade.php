@extends('layouts.app')

@section('title', 'Data Perangkat')
@section('page-title', 'Data Perangkat')

@section('breadcrumb')
    <li class="breadcrumb-item active">Data Perangkat</li>
@endsection

@section('content')

{{-- Statistik Cards --}}
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3" data-animate="fade-in-up">
        <div class="small-box" style="background: linear-gradient(135deg, rgba(6,182,212,0.15), rgba(12,74,110,0.15)); border: 1px solid rgba(6,182,212,0.2); border-radius:12px;">
            <div class="inner">
                <h3 style="color: var(--primary-light);">142</h3>
                <p style="color: var(--text-secondary);">Total Perangkat</p>
            </div>
            <div class="icon"><i class="fas fa-laptop"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3" data-animate="fade-in-up">
        <div class="small-box" style="background: linear-gradient(135deg, rgba(16,185,129,0.15), rgba(5,150,105,0.15)); border: 1px solid rgba(16,185,129,0.2); border-radius:12px;">
            <div class="inner">
                <h3 style="color: #6ee7b7;">118</h3>
                <p style="color: var(--text-secondary);">Kondisi Baik</p>
            </div>
            <div class="icon"><i class="fas fa-check-circle"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3" data-animate="fade-in-up">
        <div class="small-box" style="background: linear-gradient(135deg, rgba(245,158,11,0.15), rgba(217,119,6,0.15)); border: 1px solid rgba(245,158,11,0.2); border-radius:12px;">
            <div class="inner">
                <h3 style="color: #fcd34d;">14</h3>
                <p style="color: var(--text-secondary);">Rusak Ringan</p>
            </div>
            <div class="icon"><i class="fas fa-tools"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3" data-animate="fade-in-up">
        <div class="small-box" style="background: linear-gradient(135deg, rgba(239,68,68,0.15), rgba(185,28,28,0.15)); border: 1px solid rgba(239,68,68,0.2); border-radius:12px;">
            <div class="inner">
                <h3 style="color: #fca5a5;">10</h3>
                <p style="color: var(--text-secondary);">Rusak Berat</p>
            </div>
            <div class="icon"><i class="fas fa-times-circle"></i></div>
        </div>
    </div>
</div>

{{-- Tabel Data --}}
<div class="card" data-animate="fade-in-up">
    <div class="card-header bg-primary d-flex justify-content-between align-items-center">
        <h3 class="card-title text-white mb-0">
            <i class="fas fa-list mr-2"></i>Daftar Semua Perangkat
        </h3>
        <a href="{{ route('perangkat.create') }}" class="btn btn-sm btn-light">
            <i class="fas fa-plus mr-1"></i> Tambah Perangkat
        </a>
    </div>

    {{-- Filter --}}
    <div class="card-body border-bottom pb-3" style="background: rgba(6,182,212,0.03);">
        <div class="row align-items-end">
            <div class="col-lg-3 col-md-6 col-12 mb-2 mb-lg-0">
                <label style="font-size:12px; color: var(--text-secondary);">Kategori</label>
                <select class="form-control form-control-sm" id="filterKategori">
                    <option value="">-- Semua Kategori --</option>
                    <option>Laptop / Komputer</option>
                    <option>Printer & Scanner</option>
                    <option>Jaringan</option>
                    <option>Proyektor</option>
                    <option>UPS / Stabilizer</option>
                </select>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-2 mb-lg-0">
                <label style="font-size:12px; color: var(--text-secondary);">Kondisi</label>
                <select class="form-control form-control-sm" id="filterKondisi">
                    <option value="">-- Semua Kondisi --</option>
                    <option>Baik</option>
                    <option>Rusak Ringan</option>
                    <option>Rusak Berat</option>
                </select>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-2 mb-lg-0">
                <label style="font-size:12px; color: var(--text-secondary);">Status</label>
                <select class="form-control form-control-sm" id="filterStatus">
                    <option value="">-- Semua Status --</option>
                    <option>Tersedia</option>
                    <option>Dipinjam</option>
                    <option>Perbaikan</option>
                </select>
            </div>
            <div class="col-lg-3 col-md-6 col-12">
                <button class="btn btn-sm btn-secondary btn-block" onclick="resetFilter()">
                    <i class="fas fa-undo mr-1"></i> Reset
                </button>
            </div>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table id="tabelPerangkat" class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width:45px; font-size:12px; padding:14px 12px;">#</th>
                        <th style="font-size:12px;">Kode</th>
                        <th style="font-size:12px;">Nama Perangkat</th>
                        <th style="font-size:12px;">Kategori</th>
                        <th style="font-size:12px;">Merk / Tipe</th>
                        <th style="font-size:12px;">Tahun</th>
                        <th style="font-size:12px;">Kondisi</th>
                        <th style="font-size:12px;">Status</th>
                        <th style="font-size:12px; text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $data = [
                            ['PRG-001','Laptop Dell Latitude 5420','Laptop / Komputer','Dell','Latitude 5420','2021','Baik','Tersedia'],
                            ['PRG-002','Laptop Lenovo ThinkPad E14','Laptop / Komputer','Lenovo','ThinkPad E14','2021','Baik','Dipinjam'],
                            ['PRG-003','Komputer PC Rakitan','Laptop / Komputer','Intel','Core i5','2020','Baik','Tersedia'],
                            ['PRG-004','Printer HP LaserJet Pro','Printer & Scanner','HP','LaserJet Pro M15a','2020','Baik','Tersedia'],
                            ['PRG-005','Printer Canon PIXMA','Printer & Scanner','Canon','PIXMA iP2770','2019','Rusak Ringan','Perbaikan'],
                            ['PRG-006','Scanner Epson Perfection','Printer & Scanner','Epson','Perfection V39','2020','Baik','Tersedia'],
                            ['PRG-007','Switch Cisco 24 Port','Jaringan','Cisco','SF110-24','2019','Baik','Tersedia'],
                            ['PRG-008','Router MikroTik RB750','Jaringan','MikroTik','RB750Gr3','2020','Baik','Tersedia'],
                            ['PRG-009','Access Point TP-Link','Jaringan','TP-Link','EAP245','2021','Baik','Tersedia'],
                            ['PRG-010','Proyektor Epson EB-X41','Proyektor','Epson','EB-X41','2020','Baik','Dipinjam'],
                            ['PRG-011','Proyektor BenQ MS535','Proyektor','BenQ','MS535','2019','Rusak Ringan','Perbaikan'],
                            ['PRG-012','UPS APC Back-UPS 650VA','UPS / Stabilizer','APC','BX650LI','2020','Baik','Tersedia'],
                            ['PRG-013','UPS Prolink PRO1200SFC','UPS / Stabilizer','Prolink','PRO1200SFC','2019','Rusak Berat','Perbaikan'],
                            ['PRG-014','Laptop ASUS VivoBook 14','Laptop / Komputer','ASUS','VivoBook A416','2022','Baik','Tersedia'],
                            ['PRG-015','Printer Epson L3150','Printer & Scanner','Epson','L3150','2021','Baik','Tersedia'],
                        ];
                    @endphp

                    @foreach($data as $i => $item)
                    <tr>
                        <td style="padding:12px;">{{ $i + 1 }}</td>
                        <td style="font-size:12px; color: var(--primary-light); font-weight:600;"><code>{{ $item[0] }}</code></td>
                        <td style="font-size:13px; font-weight:600;">{{ $item[1] }}</td>
                        <td style="font-size:13px;">
                            @php
                                $iconKategori = [
                                    'Laptop / Komputer'  => 'fa-laptop',
                                    'Printer & Scanner'  => 'fa-print',
                                    'Jaringan'           => 'fa-network-wired',
                                    'Proyektor'          => 'fa-film',
                                    'UPS / Stabilizer'   => 'fa-plug',
                                ];
                                $icon = $iconKategori[$item[2]] ?? 'fa-box';
                            @endphp
                            <i class="fas {{ $icon }} mr-1" style="color: var(--primary-light);"></i>
                            {{ $item[2] }}
                        </td>
                        <td style="font-size:12px; color: var(--text-secondary);">{{ $item[3] }} {{ $item[4] }}</td>
                        <td style="font-size:12px; text-align:center;">{{ $item[5] }}</td>
                        <td>
                            @if($item[6] == 'Baik')
                                <span class="badge badge-success"><i class="fas fa-check mr-1"></i>Baik</span>
                            @elseif($item[6] == 'Rusak Ringan')
                                <span class="badge badge-warning"><i class="fas fa-exclamation mr-1"></i>Rusak Ringan</span>
                            @else
                                <span class="badge badge-danger"><i class="fas fa-times mr-1"></i>Rusak Berat</span>
                            @endif
                        </td>
                        <td>
                            @if($item[7] == 'Tersedia')
                                <span class="badge badge-primary"><i class="fas fa-check-circle mr-1"></i>Tersedia</span>
                            @elseif($item[7] == 'Dipinjam')
                                <span class="badge badge-info"><i class="fas fa-clock mr-1"></i>Dipinjam</span>
                            @else
                                <span class="badge badge-secondary"><i class="fas fa-wrench mr-1"></i>Perbaikan</span>
                            @endif
                        </td>
                        <td style="text-align:center; white-space:nowrap;">
                            <a href="#" class="btn btn-xs" title="Detail" style="background: rgba(6,182,212,0.1); color: var(--primary-light); border-radius:6px; padding:4px 8px; font-size:11px; transition: all 0.2s;">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('perangkat.edit', 1) }}" class="btn btn-xs" title="Edit" style="background: rgba(245,158,11,0.1); color: #fcd34d; border-radius:6px; padding:4px 8px; font-size:11px; margin:0 2px; transition: all 0.2s;">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button type="button" class="btn btn-xs" title="Hapus" style="background: rgba(239,68,68,0.1); color: #fca5a5; border-radius:6px; padding:4px 8px; font-size:11px; transition: all 0.2s;" onclick="konfirmasiHapus('{{ $item[1] }}')">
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
                Yakin ingin menghapus perangkat <br>
                <strong id="namaPerangkatHapus" style="color: var(--primary-light);"></strong>?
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
        var table = $('#tabelPerangkat').DataTable({
            language: { url: 'https://cdn.datatables.net/plug-ins/1.11.5/i18n/id.json' },
            pageLength: 10,
            order: [[0, 'asc']],
            columnDefs: [{ orderable: false, targets: [8] }]
        });

        $('#filterKategori').on('change', function () { table.column(3).search(this.value).draw(); });
        $('#filterKondisi').on('change', function () { table.column(6).search(this.value).draw(); });
        $('#filterStatus').on('change', function () { table.column(7).search(this.value).draw(); });
    });

    function resetFilter() {
        $('#filterKategori, #filterKondisi, #filterStatus').val('');
        $('#tabelPerangkat').DataTable().search('').columns().search('').draw();
    }

    function konfirmasiHapus(nama) {
        $('#namaPerangkatHapus').text(nama);
        $('#modalHapus').modal('show');
    }
</script>
@endsection