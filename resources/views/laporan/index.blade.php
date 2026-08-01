@extends('layouts.admin')

@section('title', 'Laporan Penjualan')
@section('page_title', 'Laporan Penjualan')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Laporan Penjualan</li>
@endsection

@section('styles')
<style>
    @media print {
        body {
            background-color: #fff !important;
            color: #000 !important;
        }
        .sidebar, .top-navbar, .breadcrumb, .toggle-sidebar-btn, .btn, .filter-card, .footer {
            display: none !important;
        }
        .main-content {
            margin-left: 0 !important;
            padding: 0 !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
            background-color: transparent !important;
        }
        .print-header {
            display: block !important;
            text-align: center;
            margin-bottom: 30px;
        }
    }
    .print-header {
        display: none;
    }
</style>
@endsection

@section('content')
<!-- Print-only Title Header -->
<div class="print-header">
    <h2 class="fw-bold mb-1">WARKOP STENCU</h2>
    <p class="mb-1">Sistem Informasi Laporan Penjualan</p>
    <small class="text-muted">
        Periode: 
        @if($reportType === 'harian')
            {{ $startDate->translatedFormat('d F Y') }} s.d {{ $endDate->translatedFormat('d F Y') }}
        @else
            {{ Carbon\Carbon::parse($month . '-01')->translatedFormat('F Y') }}
        @endif
    </small>
    <hr style="border-top: 2px dashed #000;">
</div>

<!-- Filter Panel (hidden on Print) -->
<div class="row mb-4 filter-card">
    <div class="col-12">
        <div class="card shadow-sm border-0 bg-white">
            <div class="card-header bg-white border-bottom p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-coffee"><i class="fa-solid fa-filter me-2"></i> Filter Periode Laporan</h6>
                    <div class="btn-group rounded shadow-sm" role="group">
                        <a href="{{ route('laporan.index', ['type' => 'harian']) }}" class="btn btn-sm {{ $reportType === 'harian' ? 'btn-coffee' : 'btn-outline-coffee' }}">Harian</a>
                        <a href="{{ route('laporan.index', ['type' => 'bulanan']) }}" class="btn btn-sm {{ $reportType === 'bulanan' ? 'btn-coffee' : 'btn-outline-coffee' }}">Bulanan</a>
                    </div>
                </div>
            </div>
            <div class="card-body p-4">
                @if($reportType === 'harian')
                    <form action="{{ route('laporan.index') }}" method="GET">
                        <input type="hidden" name="type" value="harian">
                        <div class="row g-3 align-items-end">
                            <div class="col-12 col-sm-4">
                                <label for="start_date" class="form-label fw-semibold">Tanggal Mulai</label>
                                <input type="date" name="start_date" id="start_date" class="form-control" value="{{ $startDate->format('Y-m-d') }}">
                            </div>
                            <div class="col-12 col-sm-4">
                                <label for="end_date" class="form-label fw-semibold">Tanggal Akhir</label>
                                <input type="date" name="end_date" id="end_date" class="form-control" value="{{ $endDate->format('Y-m-d') }}">
                            </div>
                            <div class="col-12 col-sm-4">
                                <button type="submit" class="btn btn-coffee w-100"><i class="fa-solid fa-magnifying-glass me-1"></i> Tampilkan</button>
                            </div>
                        </div>
                    </form>
                @else
                    <form action="{{ route('laporan.index') }}" method="GET">
                        <input type="hidden" name="type" value="bulanan">
                        <div class="row g-3 align-items-end">
                            <div class="col-12 col-sm-8">
                                <label for="month" class="form-label fw-semibold">Pilih Bulan</label>
                                <input type="month" name="month" id="month" class="form-control" value="{{ $month }}">
                            </div>
                            <div class="col-12 col-sm-4">
                                <button type="submit" class="btn btn-coffee w-100"><i class="fa-solid fa-magnifying-glass me-1"></i> Tampilkan</button>
                            </div>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Summary Section -->
<div class="row g-4 mb-4">
    <div class="col-6">
        <div class="card border-0 shadow-sm bg-white">
            <div class="card-body p-4 text-center">
                <span class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 0.75rem;">Total Pendapatan</span>
                <h3 class="fw-bold mb-0 text-coffee">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
    <div class="col-6">
        <div class="card border-0 shadow-sm bg-white">
            <div class="card-body p-4 text-center">
                <span class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 0.75rem;">Jumlah Transaksi</span>
                <h3 class="fw-bold mb-0 text-dark">{{ $totalTransaksi }} Kali</h3>
            </div>
        </div>
    </div>
</div>

<!-- Report Details Row -->
<div class="row g-4">
    <!-- Transactions List -->
    <div class="col-12 col-xl-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-coffee"><i class="fa-solid fa-list me-2"></i> Rincian Transaksi Penjualan</h6>
                <button onclick="window.print()" class="btn btn-sm btn-outline-coffee"><i class="fa-solid fa-print me-1"></i> Cetak Laporan</button>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle" style="font-size: 0.9rem;">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Tanggal</th>
                                <th>Meja</th>
                                <th>Kasir</th>
                                <th>Pembayaran</th>
                                <th class="text-end">Total Bayar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $tx)
                                <tr>
                                    <td><strong>#{{ str_pad($tx->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                                    <td>{{ $tx->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $tx->nomor_meja }}</td>
                                    <td>{{ $tx->user->name }}</td>
                                    <td class="text-uppercase" style="font-size: 0.8rem;">{{ $tx->metode_pembayaran }}</td>
                                    <td class="text-end fw-semibold">Rp {{ number_format($tx->total_bayar, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Tidak ada transaksi dalam periode ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if($transactions->count() > 0)
                            <tfoot>
                                <tr>
                                    <th colspan="5" class="text-end">GRAND TOTAL:</th>
                                    <th class="text-end text-coffee fs-6">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</th>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Popularity List -->
    <div class="col-12 col-xl-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom p-3">
                <h6 class="fw-bold mb-0 text-coffee"><i class="fa-solid fa-fire me-2"></i> Menu Terlaris</h6>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle" style="font-size: 0.9rem;">
                        <thead>
                            <tr>
                                <th>Nama Menu</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-end">Total Nilai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($soldItems as $sold)
                                <tr>
                                    <td><strong class="text-dark">{{ $sold->nama_menu }}</strong></td>
                                    <td class="text-center"><span class="badge bg-secondary rounded-pill p-2">{{ $sold->qty_sold }} Porsi</span></td>
                                    <td class="text-end fw-semibold text-coffee">Rp {{ number_format($sold->revenue_sold, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">Belum ada item terjual.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
