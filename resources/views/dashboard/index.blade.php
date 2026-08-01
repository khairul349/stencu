@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Ringkasan')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
@endsection

@section('styles')
<style>
    .kpi-card {
        border-radius: 16px;
        transition: transform 0.3s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.3s ease, border-color 0.3s ease;
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, var(--primary-coffee) 0%, var(--primary-coffee-dark) 100%);
        border: 1px solid rgba(197, 168, 128, 0.25) !important;
    }
    .kpi-card:hover {
        transform: translateY(-5px) scale(1.01);
        box-shadow: 0 15px 35px rgba(58, 35, 18, 0.35) !important;
        border-color: var(--accent-gold) !important;
    }

    .kpi-icon-badge {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: absolute;
        right: 20px;
        bottom: 20px;
        font-size: 1.25rem;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.12);
        color: var(--accent-gold);
    }
    .kpi-card:hover .kpi-icon-badge {
        background: var(--accent-gold);
        color: var(--primary-coffee-dark);
        transform: scale(1.1);
    }

    .text-cream-muted {
        color: rgba(239, 229, 212, 0.7);
    }
    
    .text-cream-light {
        color: var(--accent-cream);
    }

    .bg-coffee-light {
        background-color: rgba(197, 168, 128, 0.05);
        border: 1px solid rgba(197, 168, 128, 0.18);
    }
</style>
@endsection

@section('content')
<!-- KPI Cards Row -->
<div class="row g-4 mb-4">
    <!-- Pendapatan Hari Ini -->
    <div class="col-12 col-md-6 col-xl-4">
        <a href="{{ route('transaksi.history') }}" class="text-decoration-none h-100 d-block">
            <div class="card kpi-card shadow-sm border-0 h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <span class="text-uppercase text-cream-muted fw-bold d-block mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                            Pendapatan Hari Ini
                        </span>
                        <h2 class="fw-bold mb-0 text-white">
                            Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}
                        </h2>
                    </div>
                    <div class="mt-3">
                        <small class="text-cream-light fw-semibold">
                            <i class="fa-solid fa-circle-check"></i> Live Data Penjualan
                        </small>
                    </div>
                    <div class="kpi-icon-badge"><i class="fa-solid fa-wallet"></i></div>
                </div>
            </div>
        </a>
    </div>

    <!-- Pendapatan Bulan Ini -->
    <div class="col-12 col-md-6 col-xl-4">
        <a href="{{ route('transaksi.history_bulanan') }}" class="text-decoration-none h-100 d-block">
            <div class="card kpi-card shadow-sm border-0 h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <span class="text-uppercase text-cream-muted fw-bold d-block mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                            Pendapatan Bulan Ini
                        </span>
                        <h2 class="fw-bold mb-0 text-white">
                            Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}
                        </h2>
                    </div>
                    <div class="mt-3">
                        <small class="text-cream-muted">
                            Periode: {{ \Carbon\Carbon::now()->translatedFormat('F Y') }}
                        </small>
                    </div>
                    <div class="kpi-icon-badge"><i class="fa-solid fa-calendar-check"></i></div>
                </div>
            </div>
        </a>
    </div>

    <!-- Total Transaksi -->
    <div class="col-12 col-md-6 col-xl-4">
        <div class="card kpi-card shadow-sm border-0 h-100">
            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <span class="text-uppercase text-cream-muted fw-bold d-block mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                        Total Transaksi
                    </span>
                    <h2 class="fw-bold mb-0 text-white">
                        {{ number_format($totalTransaksi, 0, ',', '.') }}
                    </h2>
                </div>
                <div class="mt-3">
                    <small class="text-cream-muted">
                        Semua transaksi terdaftar
                    </small>
                </div>
                <div class="kpi-icon-badge"><i class="fa-solid fa-receipt"></i></div>
            </div>
        </div>
    </div>

    <!-- Total Menu -->
    <div class="col-12 col-md-6 col-xl-4">
        <div class="card kpi-card shadow-sm border-0 h-100">
            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <span class="text-uppercase text-cream-muted fw-bold d-block mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                        Total Menu
                    </span>
                    <h2 class="fw-bold mb-0 text-white">
                        {{ $totalMenu }} <span class="fs-6 text-cream-muted fw-normal">Item</span>
                    </h2>
                </div>
                <div class="mt-3">
                    <small class="text-cream-muted">
                        Kategori & Menu Coffee / Non-Coffee
                    </small>
                </div>
                <div class="kpi-icon-badge"><i class="fa-solid fa-bowl-food"></i></div>
            </div>
        </div>
    </div>

    <!-- Total Bahan Baku -->
    <div class="col-12 col-md-6 col-xl-4">
        <div class="card kpi-card shadow-sm border-0 h-100">
            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <span class="text-uppercase text-cream-muted fw-bold d-block mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                        Bahan Baku Terdaftar
                    </span>
                    <h2 class="fw-bold mb-0 text-white">
                        {{ $totalBahanBaku }} <span class="fs-6 text-cream-muted fw-normal">Bahan</span>
                    </h2>
                </div>
                <div class="mt-3">
                    <small class="text-cream-muted">
                        Stok logistik Warkop Stencu
                    </small>
                </div>
                <div class="kpi-icon-badge"><i class="fa-solid fa-cubes"></i></div>
            </div>
        </div>
    </div>

    <!-- Total Karyawan -->
    <div class="col-12 col-md-6 col-xl-4">
        <a href="{{ route('karyawan.index') }}" class="text-decoration-none h-100 d-block">
            <div class="card kpi-card shadow-sm border-0 h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <span class="text-uppercase text-cream-muted fw-bold d-block mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                            Karyawan & Staff
                        </span>
                        <h2 class="fw-bold mb-0 text-white">
                            {{ $totalKaryawan }} <span class="fs-6 text-cream-muted fw-normal">Orang</span>
                        </h2>
                    </div>
                    <div class="mt-3">
                        <small class="text-cream-muted">
                            Termasuk Asisten & Kasir (Aktif)
                        </small>
                    </div>
                    <div class="kpi-icon-badge"><i class="fa-solid fa-users"></i></div>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- Sales Chart Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm border-0 bg-white">
            <div class="card-header bg-white border-bottom p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-1 text-coffee">Grafik Penjualan 14 Hari Terakhir</h5>
                        <p class="text-muted mb-0 small">Visualisasi perkembangan omzet harian Warkop Stencu</p>
                    </div>
                    <i class="fa-solid fa-chart-line text-coffee fs-4"></i>
                </div>
            </div>
            <div class="card-body p-4">
                <div style="height: 350px;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('salesChart').getContext('2d');
        
        const labels = {!! json_encode($chartLabels) !!};
        const dataValues = {!! json_encode($chartValues) !!};

        // Create gradient fill
        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(197, 168, 128, 0.4)');
        gradient.addColorStop(1, 'rgba(197, 168, 128, 0.0)');
 
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: dataValues,
                    backgroundColor: gradient,
                    borderColor: '#c5a880',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#3a2312',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    label += new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(context.parsed.y);
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                family: 'Plus Jakarta Sans',
                                weight: '500'
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(197, 168, 128, 0.12)'
                        },
                        ticks: {
                            font: {
                                family: 'Plus Jakarta Sans',
                                weight: '500'
                            },
                            callback: function(value) {
                                if (value >= 1000000) {
                                    return 'Rp ' + (value / 1000000).toFixed(1) + 'M';
                                } else if (value >= 1000) {
                                    return 'Rp ' + (value / 1000).toFixed(0) + 'K';
                                }
                                return 'Rp ' + value;
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endsection
