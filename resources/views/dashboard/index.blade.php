@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')

{{-- Statistik Cards --}}
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3" data-animate="fade-in-up">
        <div class="info-box">
            <span class="info-box-icon" style="background: linear-gradient(135deg, rgba(6,182,212,0.2), rgba(12,74,110,0.2));">
                <i class="fas fa-laptop" style="color: var(--primary-light);"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Total Perangkat</span>
                <span class="info-box-number">142</span>
                <div class="progress" style="height:4px; margin-top:8px;">
                    <div class="progress-bar" style="width:100%;"></div>
                </div>
                <span class="progress-description" style="font-size:11px; color: var(--text-secondary); margin-top:4px;">
                    <i class="fas fa-arrow-up" style="color: var(--success);"></i> 12% dari bulan lalu
                </span>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3" data-animate="fade-in-up">
        <div class="info-box">
            <span class="info-box-icon" style="background: linear-gradient(135deg, rgba(16,185,129,0.2), rgba(5,150,105,0.2));">
                <i class="fas fa-check-circle" style="color: #6ee7b7;"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Kondisi Baik</span>
                <span class="info-box-number">118</span>
                <div class="progress" style="height:4px; margin-top:8px;">
                    <div class="progress-bar" style="width:83%; background: linear-gradient(90deg, #10b981, #6ee7b7) !important;"></div>
                </div>
                <span class="progress-description" style="font-size:11px; color: var(--text-secondary); margin-top:4px;">
                    83% dari total perangkat
                </span>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3" data-animate="fade-in-up">
        <div class="info-box">
            <span class="info-box-icon" style="background: linear-gradient(135deg, rgba(245,158,11,0.2), rgba(217,119,6,0.2));">
                <i class="fas fa-tools" style="color: #fcd34d;"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Dalam Perbaikan</span>
                <span class="info-box-number">14</span>
                <div class="progress" style="height:4px; margin-top:8px;">
                    <div class="progress-bar" style="width:10%; background: linear-gradient(90deg, #f59e0b, #fcd34d) !important;"></div>
                </div>
                <span class="progress-description" style="font-size:11px; color: var(--text-secondary); margin-top:4px;">
                    10% dari total perangkat
                </span>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3" data-animate="fade-in-up">
        <div class="info-box">
            <span class="info-box-icon" style="background: linear-gradient(135deg, rgba(239,68,68,0.2), rgba(185,28,28,0.2));">
                <i class="fas fa-exchange-alt" style="color: #fca5a5;"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Sedang Dipinjam</span>
                <span class="info-box-number">10</span>
                <div class="progress" style="height:4px; margin-top:8px;">
                    <div class="progress-bar" style="width:7%; background: linear-gradient(90deg, #ef4444, #fca5a5) !important;"></div>
                </div>
                <span class="progress-description" style="font-size:11px; color: var(--text-secondary); margin-top:4px;">
                    7% dari total perangkat
                </span>
            </div>
        </div>
    </div>
</div>

{{-- Grafik dan Tabel Peminjaman --}}
<div class="row mb-4">
    {{-- Chart Perangkat --}}
    <div class="col-lg-5 col-md-12 mb-4" data-animate="fade-in-up">
        <div class="card">
            <div class="card-header bg-primary">
                <h3 class="card-title text-white mb-0">
                    <i class="fas fa-chart-pie mr-2"></i>Distribusi Perangkat
                </h3>
            </div>
            <div class="card-body">
                <canvas id="chartKategori" style="max-height: 280px;"></canvas>
                <div class="row mt-4 text-center">
                    <div class="col-6 mb-3">
                        <div style="display:inline-block; width:12px; height:12px; border-radius:50%; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); margin-right:6px;"></div>
                        <div style="font-size:13px; font-weight:600; color: var(--primary-light); margin-top:4px;">Laptop/PC</div>
                        <div style="font-size:18px; font-weight:700; color: var(--text-primary);">65</div>
                    </div>
                    <div class="col-6 mb-3">
                        <div style="display:inline-block; width:12px; height:12px; border-radius:50%; background: #60a5fa; margin-right:6px;"></div>
                        <div style="font-size:13px; font-weight:600; color: #60a5fa; margin-top:4px;">Printer</div>
                        <div style="font-size:18px; font-weight:700; color: var(--text-primary);">32</div>
                    </div>
                    <div class="col-6">
                        <div style="display:inline-block; width:12px; height:12px; border-radius:50%; background: #fbbf24; margin-right:6px;"></div>
                        <div style="font-size:13px; font-weight:600; color: #fbbf24; margin-top:4px;">Jaringan</div>
                        <div style="font-size:18px; font-weight:700; color: var(--text-primary);">25</div>
                    </div>
                    <div class="col-6">
                        <div style="display:inline-block; width:12px; height:12px; border-radius:50%; background: #34d399; margin-right:6px;"></div>
                        <div style="font-size:13px; font-weight:600; color: #34d399; margin-top:4px;">Proyektor</div>
                        <div style="font-size:18px; font-weight:700; color: var(--text-primary);">12</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Peminjaman Terbaru --}}
    <div class="col-lg-7 col-md-12 mb-4" data-animate="fade-in-up">
        <div class="card">
            <div class="card-header bg-primary d-flex justify-content-between align-items-center">
                <h3 class="card-title text-white mb-0">
                    <i class="fas fa-history mr-2"></i>Peminjaman Terbaru
                </h3>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-sm btn-light">
                    <i class="fas fa-arrow-right mr-1"></i>Lihat Semua
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="font-size:12px;">Pegawai</th>
                                <th style="font-size:12px;">Perangkat</th>
                                <th style="font-size:12px;">Tgl Pinjam</th>
                                <th style="font-size:12px;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $peminjaman = [
                                    ['Budi Santoso', 'Laptop Dell Latitude', '01 Nov 2022', 'Dipinjam'],
                                    ['Siti Rahayu', 'Proyektor Epson', '31 Okt 2022', 'Dipinjam'],
                                    ['Ahmad Fauzi', 'Printer HP LaserJet', '30 Okt 2022', 'Dikembalikan'],
                                    ['Dewi Lestari', 'Laptop Lenovo ThinkPad', '28 Okt 2022', 'Terlambat'],
                                    ['Rudi Hartono', 'Switch Cisco 24 Port', '25 Okt 2022', 'Dikembalikan'],
                                ];
                            @endphp
                            @foreach($peminjaman as $item)
                            <tr>
                                <td style="font-size:13px;">
                                    <div style="width:32px; height:32px; border-radius:50%; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); display:inline-flex; align-items:center; justify-content:center; color:white; font-weight:700; font-size:12px; margin-right:8px;">
                                        {{ strtoupper(substr($item[0], 0, 1)) }}
                                    </div>
                                    <span style="font-weight:600;">{{ $item[0] }}</span>
                                </td>
                                <td style="font-size:13px;">{{ $item[1] }}</td>
                                <td style="font-size:12px; color: var(--text-secondary);">{{ $item[2] }}</td>
                                <td>
                                    @if($item[3] == 'Dipinjam')
                                        <span class="badge badge-info"><i class="fas fa-clock mr-1"></i>Dipinjam</span>
                                    @elseif($item[3] == 'Dikembalikan')
                                        <span class="badge badge-success"><i class="fas fa-check mr-1"></i>Dikembalikan</span>
                                    @else
                                        <span class="badge badge-danger"><i class="fas fa-exclamation mr-1"></i>Terlambat</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Perangkat Perlu Perhatian --}}
<div class="row">
    <div class="col-12" data-animate="fade-in-up">
        <div class="card">
            <div class="card-header bg-primary">
                <h3 class="card-title text-white mb-0">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Perangkat Perlu Perhatian
                </h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="font-size:12px;">Kode</th>
                                <th style="font-size:12px;">Nama Perangkat</th>
                                <th style="font-size:12px;">Kategori</th>
                                <th style="font-size:12px;">Kondisi</th>
                                <th style="font-size:12px;">Keterangan</th>
                                <th style="font-size:12px; text-align:center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $perangkat = [
                                    ['PRG-001', 'Laptop Dell Inspiron 14', 'Laptop/Komputer', 'Rusak Ringan', 'Keyboard tidak berfungsi sebagian'],
                                    ['PRG-045', 'Printer Canon iP2770', 'Printer & Scanner', 'Rusak Berat', 'Tidak bisa mencetak sama sekali'],
                                    ['PRG-078', 'UPS APC 650VA', 'UPS/Stabilizer', 'Rusak Ringan', 'Baterai drop, perlu penggantian'],
                                ];
                            @endphp
                            @foreach($perangkat as $item)
                            <tr>
                                <td style="font-size:12px; color: var(--primary-light); font-weight:600;"><code>{{ $item[0] }}</code></td>
                                <td style="font-size:13px; font-weight:600;">{{ $item[1] }}</td>
                                <td style="font-size:12px;">{{ $item[2] }}</td>
                                <td>
                                    @if($item[3] == 'Rusak Ringan')
                                        <span class="badge badge-warning"><i class="fas fa-exclamation-circle mr-1"></i>{{ $item[3] }}</span>
                                    @else
                                        <span class="badge badge-danger"><i class="fas fa-times-circle mr-1"></i>{{ $item[3] }}</span>
                                    @endif
                                </td>
                                <td style="font-size:12px; color: var(--text-secondary);">{{ $item[4] }}</td>
                                <td style="text-align:center;">
                                    <a href="#" class="btn btn-sm" style="background: rgba(6,182,212,0.1); color: var(--primary-light); border-radius:6px; padding:4px 10px; font-size:11px;">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('extra-js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.1/dist/chart.min.js"></script>
<script>
    const ctx = document.getElementById('chartKategori').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Laptop/PC', 'Printer', 'Jaringan', 'Proyektor', 'UPS'],
            datasets: [{
                data: [65, 32, 25, 12, 8],
                backgroundColor: [
                    'rgba(6, 182, 212, 0.8)',
                    '#60a5fa',
                    '#fbbf24',
                    '#34d399',
                    '#f87171'
                ],
                borderColor: 'rgba(15, 23, 42, 1)',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { 
                    display: false
                }
            },
            cutout: '70%'
        }
    });
</script>
@endsection