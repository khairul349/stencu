@extends('layouts.admin')

@section('title', 'History Pendapatan Bulanan')
@section('page_title', 'History Pendapatan Bulanan')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Stencu</a></li>
    <li class="breadcrumb-item active" aria-current="page">History Pendapatan Bulanan</li>
@endsection

@section('content')
<!-- Summary Stats Widgets (6 Cards) -->
<div class="row g-4 mb-4">
    <!-- Total Pendapatan -->
    <div class="col-12 col-md-6 col-xl-4">
        <div class="card kpi-card shadow-sm border-0 h-100 bg-white">
            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <span class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                        Total Pendapatan Bulan Ini
                    </span>
                    <h3 class="fw-bold mb-0 text-coffee">
                        Rp {{ number_format($totalPendapatanBulanIni, 0, ',', '.') }}
                    </h3>
                </div>
                <div class="mt-3">
                    <small class="text-success"><i class="fa-solid fa-circle-check"></i> Real-time DB sum</small>
                </div>
                <i class="fa-solid fa-wallet kpi-icon text-coffee"></i>
            </div>
        </div>
    </div>

    <!-- Total Transaksi -->
    <div class="col-12 col-md-6 col-xl-4">
        <div class="card kpi-card shadow-sm border-0 h-100 bg-white">
            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <span class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                        Total Transaksi Bulan Ini
                    </span>
                    <h3 class="fw-bold mb-0 text-dark">
                        {{ $totalTransaksiBulanIni }} Transaksi
                    </h3>
                </div>
                <div class="mt-3">
                    <small class="text-muted">Volume penjualan bulanan</small>
                </div>
                <i class="fa-solid fa-receipt kpi-icon text-dark"></i>
            </div>
        </div>
    </div>

    <!-- Rata-rata Nilai Transaksi -->
    <div class="col-12 col-md-6 col-xl-4">
        <div class="card kpi-card shadow-sm border-0 h-100 bg-white">
            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <span class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                        Rata-rata Nilai Transaksi
                    </span>
                    <h3 class="fw-bold mb-0 text-dark">
                        Rp {{ number_format($rataRataNilaiTransaksi, 0, ',', '.') }}
                    </h3>
                </div>
                <div class="mt-3">
                    <small class="text-muted">Rata-rata per struk belanja</small>
                </div>
                <i class="fa-solid fa-calculator kpi-icon text-dark"></i>
            </div>
        </div>
    </div>

    <!-- Menu Terlaris Bulan Ini -->
    <div class="col-12 col-md-6 col-xl-4">
        <div class="card kpi-card shadow-sm border-0 h-100 bg-white">
            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <span class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                        Menu Terlaris Bulan Ini
                    </span>
                    <h4 class="fw-bold mb-0 text-coffee" style="font-size: 1.15rem; line-height: 1.4;">
                        {{ $menuTerlarisBulanIni }}
                    </h4>
                </div>
                <div class="mt-3">
                    <small class="text-muted">Item paling disukai pelanggan</small>
                </div>
                <i class="fa-solid fa-fire-flame-simple kpi-icon text-coffee"></i>
            </div>
        </div>
    </div>

    <!-- Metode Pembayaran Terbanyak -->
    <div class="col-12 col-md-6 col-xl-4">
        <div class="card kpi-card shadow-sm border-0 h-100 bg-white">
            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <span class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                        Metode Pembayaran Terbanyak
                    </span>
                    <h3 class="fw-bold mb-0 text-dark" style="font-size: 1.3rem;">
                        {{ $metodeTerbanyak }}
                    </h3>
                </div>
                <div class="mt-3">
                    <small class="text-muted">Metode transaksi populer</small>
                </div>
                <i class="fa-solid fa-credit-card kpi-icon text-dark"></i>
            </div>
        </div>
    </div>

    <!-- Jumlah Pelanggan Bulan Ini -->
    <div class="col-12 col-md-6 col-xl-4">
        <div class="card kpi-card shadow-sm border-0 h-100 bg-white">
            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <span class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                        Jumlah Pelanggan Bulan Ini
                    </span>
                    <h3 class="fw-bold mb-0 text-dark">
                        {{ $jumlahPelangganBulanIni }} Pelanggan
                    </h3>
                </div>
                <div class="mt-3">
                    <small class="text-muted">Total kunjungan & pesanan</small>
                </div>
                <i class="fa-solid fa-users kpi-icon text-dark"></i>
            </div>
        </div>
    </div>
</div>

<!-- Filters Panel -->
<div class="card shadow-sm border-0 bg-white mb-4">
    <div class="card-body p-4">
        <form action="{{ route('transaksi.history_bulanan') }}" method="GET">
            <div class="row g-3 align-items-end">
                <!-- Month Filter -->
                <div class="col-12 col-md-3">
                    <label for="month" class="form-label fw-semibold small text-muted text-uppercase">Bulan</label>
                    <select name="month" id="month" class="form-select">
                        @foreach([
                            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                        ] as $num => $name)
                            <option value="{{ $num }}" {{ $month == $num ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Year Filter -->
                <div class="col-12 col-md-3">
                    <label for="year" class="form-label fw-semibold small text-muted text-uppercase">Tahun</label>
                    <select name="year" id="year" class="form-select">
                        @for($y = \Carbon\Carbon::now()->year - 2; $y <= \Carbon\Carbon::now()->year + 2; $y++)
                            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>

                <!-- Payment Method Select -->
                <div class="col-12 col-md-3">
                    <label for="payment_method" class="form-label fw-semibold small text-muted text-uppercase">Metode Pembayaran</label>
                    <select name="payment_method" id="payment_method" class="form-select">
                        <option value="">Semua Metode</option>
                        <option value="tunai" {{ request('payment_method') === 'tunai' ? 'selected' : '' }}>Tunai</option>
                        <option value="transfer" {{ request('payment_method') === 'transfer' ? 'selected' : '' }}>Transfer</option>
                    </select>
                </div>

                <!-- Action Buttons -->
                <div class="col-12 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-coffee w-100"><i class="fa-solid fa-filter me-1"></i> Filter</button>
                    <a href="{{ route('transaksi.history_bulanan') }}" class="btn btn-outline-secondary w-100"><i class="fa-solid fa-arrows-rotate"></i> Reset</a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- History Table -->
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0 bg-white">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle w-100" id="historyBulananTable">
                        <thead>
                            <tr class="table-coffee text-white">
                                <th width="5%">No</th>
                                <th>Nomor Invoice</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Nama Kasir</th>
                                <th>Nama Pelanggan</th>
                                <th>Nomor Meja</th>
                                <th>Total Pembayaran</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th width="18%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaksi as $index => $tx)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong class="text-coffee">#{{ str_pad($tx->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                                    <td>{{ $tx->created_at->format('d/m/Y') }}</td>
                                    <td>{{ $tx->created_at->format('H:i:s') }}</td>
                                    <td>{{ $tx->user->name }}</td>
                                    <td>{{ $tx->nama_pelanggan ?? 'Anonim' }}</td>
                                    <td><span class="badge bg-secondary p-2">{{ $tx->nomor_meja }}</span></td>
                                    <td><strong>Rp {{ number_format($tx->total_bayar, 0, ',', '.') }}</strong></td>
                                    <td class="text-uppercase"><span class="badge bg-light text-dark border p-2">{{ $tx->metode_pembayaran }}</span></td>
                                    <td>
                                        <span class="badge bg-success p-2"><i class="fa-solid fa-circle-check me-1"></i> Lunas</span>
                                    </td>
                                    <td>
                                        <div class="btn-group gap-2">
                                            <button type="button" class="btn btn-sm btn-outline-coffee rounded" data-bs-toggle="modal" data-bs-target="#detailModal{{ $tx->id }}">
                                                <i class="fa-solid fa-circle-info"></i> Detail
                                            </button>
                                            <a href="{{ route('pos.print', $tx->id) }}" target="_blank" class="btn btn-sm btn-coffee rounded">
                                                <i class="fa-solid fa-print"></i> Struk
                                            </a>
                                        </div>

                                        <!-- Detail Modal -->
                                        <div class="modal fade" id="detailModal{{ $tx->id }}" tabindex="-1" aria-labelledby="detailLabel{{ $tx->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content border-0 shadow">
                                                    <div class="modal-header bg-coffee text-cream">
                                                        <h5 class="modal-title fw-bold" id="detailLabel{{ $tx->id }}"><i class="fa-solid fa-receipt me-2"></i> Rincian Invoice #{{ str_pad($tx->id, 5, '0', STR_PAD_LEFT) }}</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body p-4 text-start">
                                                        <!-- Meta list -->
                                                        <div class="row g-2 mb-4 p-3 bg-light rounded border" style="font-size: 0.85rem;">
                                                            <div class="col-6">
                                                                <span class="text-muted d-block">Nomor Invoice</span>
                                                                <strong>#{{ str_pad($tx->id, 5, '0', STR_PAD_LEFT) }}</strong>
                                                            </div>
                                                            <div class="col-6">
                                                                <span class="text-muted d-block">Tanggal</span>
                                                                <strong>{{ $tx->created_at->format('d F Y') }}</strong>
                                                            </div>
                                                            <div class="col-6 mt-2">
                                                                <span class="text-muted d-block">Jam Transaksi</span>
                                                                <strong>{{ $tx->created_at->format('H:i:s') }} WIB</strong>
                                                            </div>
                                                            <div class="col-6 mt-2">
                                                                <span class="text-muted d-block">Nama Kasir</span>
                                                                <strong>{{ $tx->user->name }}</strong>
                                                            </div>
                                                            <div class="col-6 mt-2">
                                                                <span class="text-muted d-block">Nama Pelanggan</span>
                                                                <strong>{{ $tx->nama_pelanggan ?? 'Anonim' }}</strong>
                                                            </div>
                                                            <div class="col-6 mt-2">
                                                                <span class="text-muted d-block">Nomor Meja</span>
                                                                <strong>{{ $tx->nomor_meja }}</strong>
                                                            </div>
                                                        </div>

                                                        <!-- Order list -->
                                                        <h6 class="fw-bold text-coffee mb-2">Daftar Pesanan</h6>
                                                        <div class="list-group rounded mb-3" style="font-size: 0.9rem;">
                                                            @foreach($tx->details as $det)
                                                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                                                    <div>
                                                                        <strong>{{ $det->nama_menu }}</strong>
                                                                        <small class="text-muted d-block">{{ $det->jumlah }} x Rp {{ number_format($det->harga_satuan, 0, ',', '.') }}</small>
                                                                    </div>
                                                                    <span class="fw-bold text-coffee">Rp {{ number_format($det->subtotal, 0, ',', '.') }}</span>
                                                                </div>
                                                            @endforeach
                                                        </div>

                                                        <!-- Summary breakdown list -->
                                                        <h6 class="fw-bold text-coffee mb-2">Ringkasan Biaya</h6>
                                                        <div class="p-3 bg-light rounded border mb-3" style="font-size: 0.9rem;">
                                                            <div class="d-flex justify-content-between mb-1">
                                                                <span class="text-muted">Subtotal</span>
                                                                <strong>Rp {{ number_format($tx->total_bayar, 0, ',', '.') }}</strong>
                                                            </div>
                                                            <div class="d-flex justify-content-between mb-1">
                                                                <span class="text-muted">Diskon</span>
                                                                <strong class="text-success">Rp 0</strong>
                                                            </div>
                                                            <div class="d-flex justify-content-between mb-1">
                                                                <span class="text-muted">Pajak</span>
                                                                <strong>Rp 0</strong>
                                                            </div>
                                                            <hr class="my-2">
                                                            <div class="d-flex justify-content-between fw-bold text-coffee">
                                                                <span>Grand Total</span>
                                                                <span>Rp {{ number_format($tx->total_bayar, 0, ',', '.') }}</span>
                                                            </div>
                                                        </div>

                                                        <div class="d-flex justify-content-between" style="font-size: 0.9rem;">
                                                            <span>Metode Pembayaran:</span>
                                                            <strong class="text-uppercase text-coffee">{{ $tx->metode_pembayaran }}</strong>
                                                        </div>
                                                        <div class="d-flex justify-content-between mt-1" style="font-size: 0.9rem;">
                                                            <span>Status Transaksi:</span>
                                                            <strong class="text-success"><i class="fa-solid fa-check-circle"></i> Lunas</strong>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer bg-light p-3">
                                                        <button type="button" class="btn btn-secondary rounded w-100" data-bs-dismiss="modal">Tutup</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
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

@section('scripts')
<script>
    $(document).ready(function() {
        $('#historyBulananTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
            },
            pageLength: 10,
            order: [[0, 'desc']],
            responsive: true
        });
    });
</script>
@endsection
