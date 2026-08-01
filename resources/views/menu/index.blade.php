@extends('layouts.admin')

@section('title', 'Menu')
@section('page_title', 'Master Menu')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Menu</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-coffee"><i class="fa-solid fa-bowl-food me-2"></i> Daftar Menu</h5>
                <button type="button" class="btn btn-coffee" data-bs-toggle="modal" data-bs-target="#addMenuModal">
                    <i class="fa-solid fa-plus me-1"></i> Tambah Menu
                </button>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover table-striped w-100" id="menuTable">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="10%">Foto</th>
                                <th>Nama Menu</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th width="18%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($menu as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        @if($item->foto)
                                            <img src="{{ asset($item->foto) }}" alt="{{ $item->nama }}" class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                                        @else
                                            <div class="d-flex align-items-center justify-content-center bg-light text-muted border rounded" style="width: 60px; height: 60px;">
                                                <i class="fa-solid fa-image fs-4"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <strong class="text-coffee d-block">{{ $item->nama }}</strong>
                                        <small class="text-muted text-wrap d-block" style="max-width: 250px;">{{ Str::limit($item->deskripsi ?? '-', 60) }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary p-2">{{ $item->kategori->nama }}</span>
                                    </td>
                                    <td><strong>Rp {{ number_format($item->harga, 0, ',', '.') }}</strong></td>
                                    <td>
                                        @if($item->status === 'tersedia')
                                            <span class="badge bg-success p-2"><i class="fa-solid fa-circle-check me-1"></i> Tersedia</span>
                                        @else
                                            <span class="badge bg-danger p-2"><i class="fa-solid fa-circle-xmark me-1"></i> Habis</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group gap-2">
                                            <button type="button" class="btn btn-sm btn-outline-coffee rounded" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editMenuModal{{ $item->id }}">
                                                <i class="fa-solid fa-pen-to-square"></i> Edit
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger rounded" 
                                                    onclick="deleteMenu({{ $item->id }}, '{{ $item->nama }}')">
                                                <i class="fa-solid fa-trash"></i> Hapus
                                            </button>
                                        </div>

                                        <!-- Hidden delete form -->
                                        <form id="delete-form-{{ $item->id }}" action="{{ route('menu.destroy', $item->id) }}" method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>

                                        <!-- Edit Modal -->
                                        <div class="modal fade" id="editMenuModal{{ $item->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $item->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                                <div class="modal-content border-0 shadow">
                                                    <div class="modal-header bg-coffee text-cream">
                                                        <h5 class="modal-title fw-bold" id="editModalLabel{{ $item->id }}"><i class="fa-solid fa-pen-to-square me-2"></i> Edit Menu</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form action="{{ route('menu.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="modal-body p-4">
                                                            <div class="row">
                                                                <div class="col-md-6 mb-3">
                                                                    <label for="nama{{ $item->id }}" class="form-label fw-semibold">Nama Menu</label>
                                                                    <input type="text" name="nama" id="nama{{ $item->id }}" class="form-control" value="{{ $item->nama }}" required>
                                                                </div>
                                                                <div class="col-md-6 mb-3">
                                                                    <label for="kategori_id{{ $item->id }}" class="form-label fw-semibold">Kategori</label>
                                                                    <select name="kategori_id" id="kategori_id{{ $item->id }}" class="form-select" required>
                                                                        @foreach($kategori as $kat)
                                                                            <option value="{{ $kat->id }}" {{ $item->kategori_id == $kat->id ? 'selected' : '' }}>{{ $kat->nama }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-6 mb-3">
                                                                    <label for="harga{{ $item->id }}" class="form-label fw-semibold">Harga (Rp)</label>
                                                                    <input type="number" name="harga" id="harga{{ $item->id }}" class="form-control" value="{{ intval($item->harga) }}" min="0" required>
                                                                </div>
                                                                <div class="col-md-6 mb-3">
                                                                    <label for="status{{ $item->id }}" class="form-label fw-semibold">Status Ketersediaan</label>
                                                                    <select name="status" id="status{{ $item->id }}" class="form-select" required>
                                                                        <option value="tersedia" {{ $item->status === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                                                        <option value="habis" {{ $item->status === 'habis' ? 'selected' : '' }}>Habis / Kosong</option>
                                                                    </select>
                                                                </div>
                                                                <div class="col-12 mb-3">
                                                                    <label for="foto{{ $item->id }}" class="form-label fw-semibold">Ganti Foto Menu <small class="text-muted">(Opsional, Maks 2MB)</small></label>
                                                                    <input type="file" name="foto" id="foto{{ $item->id }}" class="form-control" accept="image/*">
                                                                    @if($item->foto)
                                                                        <div class="mt-2">
                                                                            <small class="text-muted d-block">Foto saat ini:</small>
                                                                            <img src="{{ asset($item->foto) }}" alt="Preview" class="img-thumbnail mt-1" style="max-height: 100px;">
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                                <div class="col-12 mb-3">
                                                                    <label for="deskripsi{{ $item->id }}" class="form-label fw-semibold">Deskripsi Menu</label>
                                                                    <textarea name="deskripsi" id="deskripsi{{ $item->id }}" class="form-control" rows="3">{{ $item->deskripsi }}</textarea>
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
<div class="modal fade" id="addMenuModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-coffee text-cream">
                <h5 class="modal-title fw-bold" id="addModalLabel"><i class="fa-solid fa-plus me-2"></i> Tambah Menu Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('menu.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama" class="form-label fw-semibold">Nama Menu</label>
                            <input type="text" name="nama" id="nama" class="form-control" required placeholder="Contoh: Es Kopi Aren" value="{{ old('nama') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="kategori_id" class="form-label fw-semibold">Kategori</label>
                            <select name="kategori_id" id="kategori_id" class="form-select" required>
                                <option value="" disabled selected>Pilih Kategori</option>
                                @foreach($kategori as $kat)
                                    <option value="{{ $kat->id }}" {{ old('kategori_id') == $kat->id ? 'selected' : '' }}>{{ $kat->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="harga" class="form-label fw-semibold">Harga (Rp)</label>
                            <input type="number" name="harga" id="harga" class="form-control" required placeholder="Contoh: 18000" min="0" value="{{ old('harga') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label fw-semibold">Status Ketersediaan</label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="tersedia" selected>Tersedia</option>
                                <option value="habis">Habis</option>
                            </select>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="foto" class="form-label fw-semibold">Foto Menu <small class="text-muted">(Opsional, Maks 2MB)</small></label>
                            <input type="file" name="foto" id="foto" class="form-control" accept="image/*">
                        </div>
                        <div class="col-12 mb-3">
                            <label for="deskripsi" class="form-label fw-semibold">Deskripsi Menu</label>
                            <textarea name="deskripsi" id="deskripsi" class="form-control" rows="3" placeholder="Masukkan deskripsi singkat tentang menu ini...">{{ old('deskripsi') }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light p-3">
                    <button type="button" class="btn btn-secondary rounded" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-coffee rounded">Tambah Menu</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#menuTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
            },
            pageLength: 10,
            responsive: true
        });
    });

    function deleteMenu(id, name) {
        Swal.fire({
            title: 'Hapus Menu?',
            text: `Apakah Anda yakin ingin menghapus menu "${name}"? Tindakan ini tidak dapat dibatalkan.`,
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
