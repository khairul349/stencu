@extends('layouts.admin')

@section('title', 'Data Transaksi')
@section('page_title', 'Riwayat Transaksi Penjualan')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Transaksi</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-white border-bottom p-3">
                <h5 class="fw-bold mb-0 text-coffee"><i class="fa-solid fa-receipt me-2"></i> Log Transaksi Masuk</h5>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover table-striped w-100" id="transaksiTable">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Tanggal & Waktu</th>
                                <th>Kasir</th>
                                <th>Meja</th>
                                <th>Pelanggan</th>
                                <th>Pembayaran</th>
                                <th>Total Bayar</th>
                                <th width="12%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaksi as $tx)
                                <tr>
                                    <td><strong class="text-coffee">#{{ str_pad($tx->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                                    <td>{{ $tx->created_at->translatedFormat('d M Y, H:i') }}</td>
                                    <td>{{ $tx->user->name }}</td>
                                    <td><span class="badge bg-secondary p-2">{{ $tx->nomor_meja }}</span></td>
                                    <td>{{ $tx->nama_pelanggan ?? 'Anonim' }}</td>
                                    <td>
                                        @if(strtolower($tx->metode_pembayaran) === 'tunai')
                                            <span class="badge bg-success p-2 text-uppercase"><i class="fa-solid fa-money-bill-wave me-1"></i> Tunai</span>
                                        @else
                                            <span class="badge bg-info p-2 text-uppercase text-dark"><i class="fa-solid fa-credit-card me-1"></i> Transfer</span>
                                        @endif
                                    </td>
                                    <td><strong>Rp {{ number_format($tx->total_bayar, 0, ',', '.') }}</strong></td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-coffee rounded" data-bs-toggle="modal" data-bs-target="#detailModal{{ $tx->id }}">
                                            <i class="fa-solid fa-circle-info"></i> Detail
                                        </button>

                                        <!-- Invoice Detail Modal -->
                                        <div class="modal fade" id="detailModal{{ $tx->id }}" tabindex="-1" aria-labelledby="detailModalLabel{{ $tx->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-md">
                                                <div class="modal-content border-0 shadow">
                                                    <div class="modal-header bg-coffee text-cream">
                                                        <h5 class="modal-title fw-bold" id="detailModalLabel{{ $tx->id }}"><i class="fa-solid fa-file-invoice-dollar me-2"></i> Rincian Pesanan #{{ str_pad($tx->id, 5, '0', STR_PAD_LEFT) }}</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body p-4">
                                                        <!-- Receipt Meta Information -->
                                                        <div class="row g-2 mb-4 p-3 bg-light rounded border border-secondary border-opacity-10" style="font-size: 0.85rem;">
                                                            <div class="col-6">
                                                                <span class="text-muted d-block">Nama Pelanggan</span>
                                                                <strong class="text-dark">{{ $tx->nama_pelanggan ?? 'Anonim' }}</strong>
                                                            </div>
                                                            <div class="col-6">
                                                                <span class="text-muted d-block">Meja Pelanggan</span>
                                                                <strong class="text-dark">{{ $tx->nomor_meja }}</strong>
                                                            </div>
                                                            <div class="col-6 mt-2">
                                                                <span class="text-muted d-block">Petugas Kasir</span>
                                                                <strong class="text-dark">{{ $tx->user->name }}</strong>
                                                            </div>
                                                            <div class="col-6 mt-2">
                                                                <span class="text-muted d-block">Metode Pembayaran</span>
                                                                <strong class="text-dark text-uppercase">{{ $tx->metode_pembayaran }}</strong>
                                                            </div>
                                                            <div class="col-12 mt-2">
                                                                <span class="text-muted d-block">Waktu Transaksi</span>
                                                                <strong class="text-dark">{{ $tx->created_at->translatedFormat('d F Y, H:i:s') }}</strong>
                                                            </div>
                                                        </div>

                                                        <!-- Order Item List -->
                                                        <h6 class="fw-bold text-coffee mb-2">Item Belanja</h6>
                                                        <div class="list-group rounded mb-3">
                                                            @foreach($tx->details as $detail)
                                                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                                                    <div>
                                                                        <strong class="text-dark" style="font-size: 0.9rem;">{{ $detail->nama_menu }}</strong>
                                                                        <small class="text-muted d-block">
                                                                            {{ $detail->jumlah }} x Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}
                                                                        </small>
                                                                    </div>
                                                                    <span class="fw-bold text-coffee" style="font-size: 0.95rem;">
                                                                        Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                                                    </span>
                                                                </div>
                                                            @endforeach
                                                        </div>

                                                        <!-- Totals Display -->
                                                        <div class="d-flex justify-content-between align-items-center border-top pt-3">
                                                            <span class="fw-bold fs-6 text-muted">Grand Total</span>
                                                            <span class="fw-bold fs-5 text-coffee">Rp {{ number_format($tx->total_bayar, 0, ',', '.') }}</span>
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
        $('#transaksiTable').DataTable({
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
