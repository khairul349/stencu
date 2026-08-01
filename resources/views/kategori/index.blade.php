@extends('layouts.admin')

@section('title', 'Kategori Menu')
@section('page_title', 'Master Kategori Menu')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Kategori Menu</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-coffee"><i class="fa-solid fa-tags me-2"></i> Daftar Kategori</h5>
                <button type="button" class="btn btn-coffee" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                    <i class="fa-solid fa-plus me-1"></i> Tambah Kategori
                </button>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover table-striped w-100" id="categoryTable">
                        <thead>
                            <tr>
                                <th width="10%">No</th>
                                <th>Nama Kategori</th>
                                <th width="25%">Jumlah Menu Terkait</th>
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kategori as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong class="text-coffee">{{ $item->nama }}</strong></td>
                                    <td>
                                        <span class="badge bg-secondary p-2">
                                            {{ $item->menus()->count() }} Item
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group gap-2">
                                            <button type="button" class="btn btn-sm btn-outline-coffee rounded" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editCategoryModal{{ $item->id }}">
                                                <i class="fa-solid fa-pen-to-square"></i> Edit
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger rounded" 
                                                    onclick="deleteCategory({{ $item->id }}, '{{ $item->nama }}')">
                                                <i class="fa-solid fa-trash"></i> Hapus
                                            </button>
                                        </div>

                                        <!-- Hidden delete form -->
                                        <form id="delete-form-{{ $item->id }}" action="{{ route('kategori.destroy', $item->id) }}" method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>

                                        <!-- Edit Modal -->
                                        <div class="modal fade" id="editCategoryModal{{ $item->id }}" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content border-0 shadow">
                                                    <div class="modal-header bg-coffee text-cream">
                                                        <h5 class="modal-title fw-bold" id="editModalLabel"><i class="fa-solid fa-pen-to-square me-2"></i> Edit Kategori</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form action="{{ route('kategori.update', $item->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="modal-body p-4">
                                                            <div class="mb-3">
                                                                <label for="nama{{ $item->id }}" class="form-label fw-semibold">Nama Kategori</label>
                                                                <input type="text" name="nama" id="nama{{ $item->id }}" class="form-control" value="{{ $item->nama }}" required placeholder="Contoh: Coffee, Non-Coffee">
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
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-coffee text-cream">
                <h5 class="modal-title fw-bold" id="addModalLabel"><i class="fa-solid fa-plus me-2"></i> Tambah Kategori Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('kategori.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold">Nama Kategori</label>
                        <input type="text" name="nama" id="nama" class="form-control" required placeholder="Contoh: Coffee, Non-Coffee" value="{{ old('nama') }}">
                    </div>
                </div>
                <div class="modal-footer bg-light p-3">
                    <button type="button" class="btn btn-secondary rounded" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-coffee rounded">Tambah Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#categoryTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
            },
            pageLength: 10,
            responsive: true
        });
    });

    function deleteCategory(id, name) {
        Swal.fire({
            title: 'Hapus Kategori?',
            text: `Apakah Anda yakin ingin menghapus kategori "${name}"? Tindakan ini tidak dapat dibatalkan.`,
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
