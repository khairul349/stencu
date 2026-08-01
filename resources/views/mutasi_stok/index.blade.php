@extends('layouts.admin')

@section('title', 'Mutasi Stok')
@section('page_title', 'Mutasi Stok Bahan Baku')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Mutasi Stok</li>
@endsection

@section('content')
@if(session('swal_success'))
    <div class="alert alert-success alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert" style="border-radius: 8px;">
        <i class="fa-solid fa-circle-check me-2"></i>
        {{ session('swal_success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0 bg-white">
            <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-coffee"><i class="fa-solid fa-shuffle me-2"></i> Daftar Mutasi Stok</h5>
                <a href="{{ route('mutasi-stok.create') }}" class="btn btn-coffee">
                    <i class="fa-solid fa-plus-circle me-1"></i> Tambah Mutasi
                </a>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle w-100" id="mutasiTable">
                        <thead>
                            <tr class="table-coffee text-white">
                                <th width="5%">No</th>
                                <th>Tanggal</th>
                                <th>Bahan Baku</th>
                                <th>Tipe</th>
                                <th>Jumlah</th>
                                <th>Keterangan</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($mutasi as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td class="text-secondary fw-semibold">
                                        {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="fw-semibold text-coffee">{{ $item->bahanBaku->nama ?? '-' }}</td>
                                    <td>
                                        @if($item->tipe === 'masuk')
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2.5 py-1.5" style="font-size: 0.75rem;">
                                                <i class="fa-solid fa-circle-arrow-down me-1"></i> Masuk
                                            </span>
                                        @else
                                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2.5 py-1.5" style="font-size: 0.75rem;">
                                                <i class="fa-solid fa-circle-arrow-up me-1"></i> Keluar
                                            </span>
                                        @endif
                                    </td>
                                    <td class="fw-bold text-dark">{{ floatval($item->jumlah) }} <span class="text-muted small fw-normal">{{ $item->bahanBaku->satuan ?? '' }}</span></td>
                                    <td>{{ $item->keterangan ?? '-' }}</td>
                                    <td>
                                        <div class="btn-group gap-2">
                                            <a href="{{ route('mutasi-stok.edit', $item->id) }}" class="btn btn-sm btn-outline-coffee rounded">
                                                <i class="fa-solid fa-pen-to-square"></i> Edit
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-danger rounded" onclick="confirmDelete({{ $item->id }}, '{{ $item->bahanBaku->nama ?? 'Bahan' }}', '{{ $item->jumlah }}')">
                                                <i class="fa-solid fa-trash"></i> Hapus
                                            </button>
                                        </div>

                                        <form id="delete-form-{{ $item->id }}" action="{{ route('mutasi-stok.destroy', $item->id) }}" method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-3">
                    {{ $mutasi->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#mutasiTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
            },
            pageLength: 15,
            responsive: true,
            searching: true,
            paging: false, // handled by Laravel Pagination, or enable if wanted
            info: false
        });
    });

    function confirmDelete(id, name, amount) {
        Swal.fire({
            title: 'Hapus Mutasi Stok?',
            text: "Apakah Anda yakin ingin menghapus mutasi " + amount + " pada '" + name + "'? Stok bahan baku akan dikembalikan/disesuaikan secara otomatis.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@endsection
