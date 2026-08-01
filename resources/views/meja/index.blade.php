@extends('layouts.admin')

@section('title', 'Meja Pelanggan')
@section('page_title', 'Master Meja Pelanggan')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Meja</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-coffee"><i class="fa-solid fa-chair me-2"></i> Daftar Meja</h5>
                <button type="button" class="btn btn-coffee" data-bs-toggle="modal" data-bs-target="#addMejaModal">
                    <i class="fa-solid fa-plus me-1"></i> Tambah Meja
                </button>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover table-striped w-100" id="mejaTable">
                        <thead>
                            <tr>
                                <th width="10%">No</th>
                                <th>Nomor Meja</th>
                                <th>Status</th>
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($meja as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong class="text-coffee">{{ $item->nomor_meja }}</strong></td>
                                    <td>
                                        @if($item->status === 'tersedia')
                                            <span class="badge bg-success p-2"><i class="fa-solid fa-check-circle me-1"></i> Tersedia</span>
                                        @else
                                            <span class="badge bg-warning text-dark p-2"><i class="fa-solid fa-user me-1"></i> Terisi</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group gap-2">
                                            <button type="button" class="btn btn-sm btn-outline-coffee rounded" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editMejaModal{{ $item->id }}">
                                                <i class="fa-solid fa-pen-to-square"></i> Edit
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger rounded" 
                                                    onclick="deleteMeja({{ $item->id }}, '{{ $item->nomor_meja }}')">
                                                <i class="fa-solid fa-trash"></i> Hapus
                                            </button>
                                        </div>

                                        <!-- Hidden delete form -->
                                        <form id="delete-form-{{ $item->id }}" action="{{ route('meja.destroy', $item->id) }}" method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>

                                        <!-- Edit Modal -->
                                        <div class="modal fade" id="editMejaModal{{ $item->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $item->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content border-0 shadow">
                                                    <div class="modal-header bg-coffee text-cream">
                                                        <h5 class="modal-title fw-bold" id="editModalLabel{{ $item->id }}"><i class="fa-solid fa-pen-to-square me-2"></i> Edit Meja</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form action="{{ route('meja.update', $item->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="modal-body p-4">
                                                            <div class="mb-3">
                                                                <label for="nomor_meja{{ $item->id }}" class="form-label fw-semibold">Nomor Meja</label>
                                                                <input type="text" name="nomor_meja" id="nomor_meja{{ $item->id }}" class="form-control" value="{{ $item->nomor_meja }}" required placeholder="Contoh: Meja 01, VIP 01">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="status{{ $item->id }}" class="form-label fw-semibold">Status Meja</label>
                                                                <select name="status" id="status{{ $item->id }}" class="form-select" required>
                                                                    <option value="tersedia" {{ $item->status === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                                                    <option value="terisi" {{ $item->status === 'terisi' ? 'selected' : '' }}>Terisi / Booked</option>
                                                                </select>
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
<div class="modal fade" id="addMejaModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-coffee text-cream">
                <h5 class="modal-title fw-bold" id="addModalLabel"><i class="fa-solid fa-plus me-2"></i> Tambah Meja Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('meja.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="nomor_meja" class="form-label fw-semibold">Nomor Meja</label>
                        <input type="text" name="nomor_meja" id="nomor_meja" class="form-control" required placeholder="Contoh: Meja 01, VIP 01" value="{{ old('nomor_meja') }}">
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label fw-semibold">Status Meja</label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="tersedia" selected>Tersedia</option>
                            <option value="terisi">Terisi</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light p-3">
                    <button type="button" class="btn btn-secondary rounded" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-coffee rounded">Tambah Meja</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#mejaTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
            },
            pageLength: 10,
            responsive: true
        });
    });

    function deleteMeja(id, number) {
        Swal.fire({
            title: 'Hapus Meja?',
            text: `Apakah Anda yakin ingin menghapus "${number}"? Tindakan ini tidak dapat dibatalkan.`,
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
