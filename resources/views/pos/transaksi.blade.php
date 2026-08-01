@extends('layouts.pos')

@section('styles')
<!-- DataTables Bootstrap 5 CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<style>
    .pos-transaksi-content {
        padding: 30px;
        overflow-y: auto;
        width: 100%;
        height: 100%;
    }
    .filter-tab-btn {
        background-color: #fff;
        border: 1px solid rgba(197, 168, 128, 0.25);
        color: var(--primary-coffee);
        border-radius: 10px;
        padding: 8px 18px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
    }
    .filter-tab-btn.active, .filter-tab-btn:hover {
        background: linear-gradient(135deg, var(--accent-gold) 0%, var(--primary-coffee) 100%);
        border-color: transparent;
        color: #fff;
        box-shadow: 0 4px 12px rgba(197, 168, 128, 0.2);
    }
    .table-coffee th {
        background: linear-gradient(135deg, var(--primary-coffee) 0%, var(--primary-coffee-dark) 100%) !important;
        color: var(--accent-cream) !important;
    }
</style>
@endsection

@section('content')
<div class="pos-transaksi-content">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-coffee"><i class="fa-solid fa-file-invoice-dollar me-2"></i> Riwayat Transaksi Kasir</h4>
            <p class="text-muted mb-0 small">Daftar transaksi yang diselesaikan oleh kasir.</p>
        </div>
        
        <!-- Filter Tabs -->
        <div class="d-flex gap-2">
            <a href="{{ route('pos.transaksi', ['filter' => 'hari_ini']) }}" class="filter-tab-btn {{ $filter === 'hari_ini' ? 'active' : '' }}">Hari Ini</a>
            <a href="{{ route('pos.transaksi', ['filter' => 'minggu_ini']) }}" class="filter-tab-btn {{ $filter === 'minggu_ini' ? 'active' : '' }}">Minggu Ini</a>
            <a href="{{ route('pos.transaksi', ['filter' => 'bulan_ini']) }}" class="filter-tab-btn {{ $filter === 'bulan_ini' ? 'active' : '' }}">Bulan Ini</a>
            <a href="{{ route('pos.transaksi', ['filter' => 'semua']) }}" class="filter-tab-btn {{ $filter === 'semua' ? 'active' : '' }}">Semua</a>
        </div>
    </div>

    <!-- Data Table Card -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle w-100" id="posTransaksiTable">
                    <thead>
                        <tr class="table-coffee">
                            <th width="5%">No</th>
                            <th>Nomor Invoice</th>
                            <th>Tanggal & Waktu</th>
                            <th>Nama Pelanggan</th>
                            <th>Nomor Meja</th>
                            <th>Total Pembayaran</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksi as $index => $tx)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong class="text-coffee">#{{ str_pad($tx->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                                <td>{{ $tx->created_at->translatedFormat('d M Y, H:i') }}</td>
                                <td>{{ $tx->nama_pelanggan ?? 'Anonim' }}</td>
                                <td><span class="badge bg-secondary p-2">{{ $tx->nomor_meja }}</span></td>
                                <td><strong>Rp {{ number_format($tx->total_bayar, 0, ',', '.') }}</strong></td>
                                <td class="text-uppercase">
                                    @if(strtolower($tx->metode_pembayaran) === 'tunai')
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2.5 py-1.5" style="font-size: 0.75rem;">
                                            <i class="fa-solid fa-money-bill-wave me-1"></i> Tunai
                                        </span>
                                    @else
                                        <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-2.5 py-1.5" style="font-size: 0.75rem;">
                                            <i class="fa-solid fa-credit-card me-1"></i> Transfer
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-success p-2"><i class="fa-solid fa-circle-check me-1"></i> Lunas</span>
                                </td>
                                <td>
                                    <div class="btn-group gap-2">
                                        <button type="button" class="btn btn-sm btn-outline-coffee rounded" data-bs-toggle="modal" data-bs-target="#detailModal{{ $tx->id }}">
                                            <i class="fa-solid fa-circle-info"></i> Detail
                                        </button>
                                        <a href="{{ route('pos.print', $tx->id) }}" target="_blank" class="btn btn-sm btn-coffee rounded">
                                            <i class="fa-solid fa-print"></i> Cetak Struk
                                        </a>
                                    </div>

                                    <!-- Detail Modal -->
                                    <div class="modal fade" id="detailModal{{ $tx->id }}" tabindex="-1" aria-labelledby="detailLabel{{ $tx->id }}" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow">
                                                <div class="modal-header bg-coffee text-cream">
                                                    <h5 class="modal-title fw-bold" id="detailLabel{{ $tx->id }}"><i class="fa-solid fa-receipt me-2"></i> Rincian Transaksi #{{ str_pad($tx->id, 5, '0', STR_PAD_LEFT) }}</h5>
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
                                                            <strong>{{ $tx->created_at->translatedFormat('d M Y, H:i') }}</strong>
                                                        </div>
                                                        <div class="col-6 mt-2">
                                                            <span class="text-muted d-block">Kasir</span>
                                                            <strong>{{ $tx->user->name }}</strong>
                                                        </div>
                                                        <div class="col-6 mt-2">
                                                            <span class="text-muted d-block">Nama Pelanggan</span>
                                                            <strong>{{ $tx->nama_pelanggan ?? 'Anonim' }}</strong>
                                                        </div>
                                                        <div class="col-12 mt-2">
                                                            <span class="text-muted d-block">Nomor Meja</span>
                                                            <strong>{{ $tx->nomor_meja }}</strong>
                                                        </div>
                                                    </div>

                                                    <!-- Order list -->
                                                    <h6 class="fw-bold text-coffee mb-2">Daftar Menu</h6>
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
                                                        <span>Status:</span>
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
@endsection

@section('scripts')
<!-- DataTables JS & Bootstrap Theme Integration -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        $('#posTransaksiTable').DataTable({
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
