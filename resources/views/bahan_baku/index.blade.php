@extends('layouts.admin')

@section('title', 'Bahan Baku')
@section('page_title', 'Master Bahan Baku')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Bahan Baku</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-coffee"><i class="fa-solid fa-cubes me-2"></i> Stok Bahan Baku</h5>
                <button type="button" class="btn btn-coffee" data-bs-toggle="modal" data-bs-target="#addBahanModal">
                    <i class="fa-solid fa-plus me-1"></i> Tambah Bahan
                </button>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover table-striped w-100" id="bahanTable">
                        <thead>
                            <tr>
                                <th width="10%">No</th>
                                <th>Nama Bahan Baku</th>
                                <th>Stok Tersedia</th>
                                <th>Satuan</th>
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bahanBaku as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong class="text-coffee">{{ $item->nama }}</strong></td>
                                    <td>
                                        @if($item->stok <= 5)
                                            <span class="text-danger fw-bold"><i class="fa-solid fa-triangle-exclamation"></i> {{ floatval($item->stok) }}</span>
                                        @else
                                            <span class="text-dark fw-semibold">{{ floatval($item->stok) }}</span>
                                        @endif
                                    </td>
                                    <td><span class="badge bg-secondary p-2">{{ $item->satuan }}</span></td>
                                    <td>
                                        <div class="btn-group gap-2">
                                            <button type="button" class="btn btn-sm btn-outline-coffee rounded" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editBahanModal{{ $item->id }}">
                                                <i class="fa-solid fa-pen-to-square"></i> Edit
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger rounded" 
                                                    onclick="deleteBahan({{ $item->id }}, '{{ $item->nama }}')">
                                                <i class="fa-solid fa-trash"></i> Hapus
                                            </button>
                                        </div>

                                        <!-- Hidden delete form -->
                                        <form id="delete-form-{{ $item->id }}" action="{{ route('bahan_baku.destroy', $item->id) }}" method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>

                                        <!-- Edit Modal -->
                                        <div class="modal fade" id="editBahanModal{{ $item->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $item->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content border-0 shadow">
                                                    <div class="modal-header bg-coffee text-cream">
                                                        <h5 class="modal-title fw-bold" id="editModalLabel{{ $item->id }}"><i class="fa-solid fa-pen-to-square me-2"></i> Edit Bahan Baku</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form action="{{ route('bahan_baku.update', $item->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="modal-body p-4">
                                                            <div class="mb-3">
                                                                <label for="nama{{ $item->id }}" class="form-label fw-semibold">Nama Bahan Baku</label>
                                                                <input type="text" name="nama" id="nama{{ $item->id }}" class="form-control" value="{{ $item->nama }}" required>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-6 mb-3">
                                                                    <label for="stok{{ $item->id }}" class="form-label fw-semibold">Jumlah Stok</label>
                                                                    <input type="number" name="stok" id="stok{{ $item->id }}" class="form-control" value="{{ floatval($item->stok) }}" step="0.01" min="0" required>
                                                                </div>
                                                                <div class="col-6 mb-3">
                                                                    <label for="satuan{{ $item->id }}" class="form-label fw-semibold">Satuan</label>
                                                                    <input type="text" name="satuan" id="satuan{{ $item->id }}" class="form-control" value="{{ $item->satuan }}" required placeholder="Contoh: kg, liter, pcs">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer bg-light p-3">
                                                            <button type="button" class="btn btn-secondary rounded" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-coffee rounded">Simpan Perubahan</button>
                                                        </div>
                                                    </form>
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

<!-- Add Modal -->
<div class="modal fade" id="addBahanModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-coffee text-cream">
                <h5 class="modal-title fw-bold" id="addModalLabel"><i class="fa-solid fa-plus me-2"></i> Tambah Bahan Baku</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('bahan_baku.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold">Nama Bahan Baku</label>
                        <input type="text" name="nama" id="nama" class="form-control" required placeholder="Contoh: Biji Kopi Arabika" value="{{ old('nama') }}">
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label for="stok" class="form-label fw-semibold">Jumlah Stok</label>
                            <input type="number" name="stok" id="stok" class="form-control" required placeholder="Contoh: 10" step="0.01" min="0" value="{{ old('stok') }}">
                        </div>
                        <div class="col-6 mb-3">
                            <label for="satuan" class="form-label fw-semibold">Satuan</label>
                            <input type="text" name="satuan" id="satuan" class="form-control" required placeholder="Contoh: kg, liter, pcs" value="{{ old('satuan') }}">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light p-3">
                    <button type="button" class="btn btn-secondary rounded" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-coffee rounded">Tambah Bahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#bahanTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
            },
            pageLength: 10,
            responsive: true
        });
    });

    function deleteBahan(id, name) {
        Swal.fire({
            title: 'Hapus Bahan Baku?',
            text: `Apakah Anda yakin ingin menghapus "${name}"? Tindakan ini tidak dapat dibatalkan.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`delete-form-${id}`).submit();
            }
        });
    }
</script>
@endsection
