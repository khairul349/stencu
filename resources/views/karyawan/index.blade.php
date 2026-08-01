@extends('layouts.admin')

@section('title', 'Data Karyawan')
@section('page_title', 'Master Data Karyawan')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Karyawan</li>
@endsection

@section('styles')
<style>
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
</style>
@endsection

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
        <!-- Filter tabs -->
        <div class="d-flex gap-2">
            <a href="{{ route('karyawan.index', ['filter' => 'semua']) }}" class="filter-tab-btn {{ $filter === 'semua' ? 'active' : '' }}">Semua</a>
            <a href="{{ route('karyawan.index', ['filter' => 'assistant']) }}" class="filter-tab-btn {{ $filter === 'assistant' ? 'active' : '' }}">Asisten Boss</a>
            <a href="{{ route('karyawan.index', ['filter' => 'barista']) }}" class="filter-tab-btn {{ $filter === 'barista' ? 'active' : '' }}">Barista</a>
            <a href="{{ route('karyawan.index', ['filter' => 'cashier']) }}" class="filter-tab-btn {{ $filter === 'cashier' ? 'active' : '' }}">Kasir</a>
        </div>

        <button type="button" class="btn btn-coffee" data-bs-toggle="modal" data-bs-target="#addKaryawanModal">
            <i class="fa-solid fa-user-plus me-1"></i> Tambah Karyawan
        </button>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0 bg-white">
            <div class="card-header bg-white border-bottom p-3">
                <h5 class="fw-bold mb-0 text-coffee"><i class="fa-solid fa-users me-2"></i> Daftar Karyawan</h5>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle w-100" id="karyawanTable">
                        <thead>
                            <tr class="table-coffee text-white">
                                <th width="5%">No</th>
                                <th>Kode</th>
                                <th width="10%">Foto</th>
                                <th>Nama</th>
                                <th>Jenis Kelamin</th>
                                <th>Nomor HP</th>
                                <th>Jabatan</th>
                                <th>Tanggal Masuk</th>
                                <th>Status</th>
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($employees as $index => $emp)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong class="text-coffee">{{ $emp->kode_karyawan }}</strong></td>
                                    <td>
                                        @if($emp->foto)
                                            <img src="{{ asset($emp->foto) }}" class="rounded-circle border" style="width: 45px; height: 45px; object-fit: cover;" alt="Foto">
                                        @else
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($emp->nama_karyawan) }}&background=4e3629&color=f5ebd6&size=45" class="rounded-circle" style="width: 45px; height: 45px; object-fit: cover;" alt="Avatar">
                                        @endif
                                    </td>
                                    <td class="fw-semibold text-coffee">{{ $emp->nama_karyawan }}</td>
                                    <td>{{ $emp->jenis_kelamin }}</td>
                                    <td>{{ $emp->nomor_hp }}</td>
                                    <td>
                                        @if($emp->jabatan === 'assistant')
                                            <span class="badge bg-warning text-dark text-uppercase px-2 py-1">Asisten Boss</span>
                                        @elseif($emp->jabatan === 'barista')
                                            <span class="badge bg-coffee text-uppercase px-2 py-1">Barista</span>
                                        @elseif($emp->jabatan === 'cashier')
                                            <span class="badge bg-info text-dark text-uppercase px-2 py-1">Kasir</span>
                                        @else
                                            <span class="badge bg-secondary text-uppercase px-2 py-1">{{ $emp->jabatan }}</span>
                                        @endif
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($emp->tanggal_masuk)->format('d/m/Y') }}</td>
                                    <td>
                                        @if($emp->status === 'aktif')
                                            <span class="badge bg-success px-2 py-1"><i class="fa-solid fa-circle-check me-1"></i> Aktif</span>
                                        @else
                                            <span class="badge bg-secondary px-2 py-1"><i class="fa-solid fa-circle-xmark me-1"></i> Nonaktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group gap-2">
                                            <!-- Detail Button -->
                                            <button type="button" class="btn btn-sm btn-outline-secondary rounded" data-bs-toggle="modal" data-bs-target="#detailKaryawanModal{{ $emp->id }}">
                                                <i class="fa-solid fa-eye"></i> Detail
                                            </button>
                                            
                                            <!-- Edit Button -->
                                            <button type="button" class="btn btn-sm btn-outline-coffee rounded" data-bs-toggle="modal" data-bs-target="#editKaryawanModal{{ $emp->id }}">
                                                <i class="fa-solid fa-edit"></i> Edit
                                            </button>

                                            <!-- Delete Button (Both Boss and Assistant can delete based on new request) -->
                                            <button type="button" class="btn btn-sm btn-outline-danger rounded" onclick="confirmDelete({{ $emp->id }}, '{{ $emp->nama_karyawan }}')">
                                                <i class="fa-solid fa-trash"></i> Hapus
                                            </button>
                                            <form id="delete-form-{{ $emp->id }}" action="{{ route('karyawan.destroy', $emp->id) }}" method="POST" style="display: none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </div>

                                        <!-- Detail Modal -->
                                        <div class="modal fade" id="detailKaryawanModal{{ $emp->id }}" tabindex="-1" aria-labelledby="detailLabel{{ $emp->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content border-0 shadow">
                                                    <div class="modal-header bg-coffee text-cream">
                                                        <h5 class="modal-title fw-bold" id="detailLabel{{ $emp->id }}"><i class="fa-solid fa-id-card me-2"></i> Detail Data Karyawan</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body p-4 text-center">
                                                        <div class="mb-3">
                                                            @if($emp->foto)
                                                                <img src="{{ asset($emp->foto) }}" class="rounded-circle border border-3 border-light shadow" style="width: 100px; height: 100px; object-fit: cover;" alt="Photo">
                                                            @else
                                                                <img src="https://ui-avatars.com/api/?name={{ urlencode($emp->nama_karyawan) }}&background=4e3629&color=f5ebd6&size=100" class="rounded-circle border border-3 border-light shadow" style="width: 100px; height: 100px; object-fit: cover;" alt="Avatar">
                                                            @endif
                                                        </div>
                                                        <h4 class="fw-bold mb-1 text-coffee">{{ $emp->nama_karyawan }}</h4>
                                                        <span class="badge text-uppercase p-2 mb-2 {{ $emp->jabatan === 'assistant' ? 'bg-warning text-dark' : ($emp->jabatan === 'barista' ? 'bg-coffee' : ($emp->jabatan === 'cashier' ? 'bg-info text-dark' : 'bg-secondary')) }}">
                                                            {{ $emp->jabatan === 'assistant' ? 'Asisten Boss' : ($emp->jabatan === 'barista' ? 'Barista' : ($emp->jabatan === 'cashier' ? 'Kasir' : ucfirst($emp->jabatan))) }}
                                                        </span>
                                                        <div class="text-muted small mb-3">Kode: {{ $emp->kode_karyawan }}</div>

                                                        <div class="text-start p-3 bg-light rounded border" style="font-size: 0.9rem;">
                                                            <div class="row g-2">
                                                                <div class="col-4 text-muted">Gender:</div>
                                                                <div class="col-8 fw-semibold">{{ $emp->jenis_kelamin }}</div>

                                                                <div class="col-4 text-muted">Tgl Lahir:</div>
                                                                <div class="col-8 fw-semibold">{{ \Carbon\Carbon::parse($emp->tanggal_lahir)->translatedFormat('d F Y') }}</div>

                                                                <div class="col-4 text-muted">No HP:</div>
                                                                <div class="col-8 fw-semibold">{{ $emp->nomor_hp }}</div>

                                                                <div class="col-4 text-muted">Gaji:</div>
                                                                <div class="col-8 fw-semibold">Rp {{ number_format($emp->gaji, 0, ',', '.') }}</div>

                                                                <div class="col-4 text-muted">Alamat:</div>
                                                                <div class="col-8 fw-semibold">{{ $emp->alamat }}</div>

                                                                <div class="col-4 text-muted">Status:</div>
                                                                <div class="col-8">
                                                                    @if($emp->status === 'aktif')
                                                                        <span class="badge bg-success">Aktif</span>
                                                                    @else
                                                                        <span class="badge bg-secondary">Nonaktif</span>
                                                                    @endif
                                                                </div>

                                                                <div class="col-4 text-muted">Tgl Masuk:</div>
                                                                <div class="col-8 fw-semibold">{{ \Carbon\Carbon::parse($emp->tanggal_masuk)->translatedFormat('d F Y') }}</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer bg-light">
                                                        <button type="button" class="btn btn-secondary rounded w-100" data-bs-dismiss="modal">Tutup</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Edit Modal -->
                                        <div class="modal fade" id="editKaryawanModal{{ $emp->id }}" tabindex="-1" aria-labelledby="editLabel{{ $emp->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content border-0 shadow">
                                                    <div class="modal-header bg-coffee text-cream">
                                                        <h5 class="modal-title fw-bold" id="editLabel{{ $emp->id }}"><i class="fa-solid fa-user-pen me-2"></i> Edit Data Karyawan</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form action="{{ route('karyawan.update', $emp->id) }}" method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="modal-body p-4 text-start">
                                                            <div class="mb-3 text-center">
                                                                @if($emp->foto)
                                                                    <img src="{{ asset($emp->foto) }}" class="rounded-circle border" style="width: 80px; height: 80px; object-fit: cover;" id="photo-preview-edit-{{ $emp->id }}">
                                                                @else
                                                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($emp->nama_karyawan) }}&background=4e3629&color=f5ebd6&size=80" class="rounded-circle border" style="width: 80px; height: 80px; object-fit: cover;" id="photo-preview-edit-{{ $emp->id }}">
                                                                @endif
                                                            </div>

                                                            <div class="mb-3">
                                                                <label for="nama_karyawan{{ $emp->id }}" class="form-label fw-semibold">Nama Lengkap</label>
                                                                <input type="text" name="nama_karyawan" id="nama_karyawan{{ $emp->id }}" class="form-control" value="{{ old('nama_karyawan', $emp->nama_karyawan) }}" required>
                                                            </div>

                                                            <div class="row g-2 mb-3">
                                                                <div class="col-6">
                                                                    <label for="jenis_kelamin{{ $emp->id }}" class="form-label fw-semibold">Jenis Kelamin</label>
                                                                    <select name="jenis_kelamin" id="jenis_kelamin{{ $emp->id }}" class="form-select" required>
                                                                        <option value="Laki-laki" {{ $emp->jenis_kelamin === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                                                        <option value="Perempuan" {{ $emp->jenis_kelamin === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                                                    </select>
                                                                </div>
                                                                <div class="col-6">
                                                                    <label for="tanggal_lahir{{ $emp->id }}" class="form-label fw-semibold">Tanggal Lahir</label>
                                                                    <input type="date" name="tanggal_lahir" id="tanggal_lahir{{ $emp->id }}" class="form-control" value="{{ old('tanggal_lahir', $emp->tanggal_lahir) }}" required>
                                                                </div>
                                                            </div>

                                                            <div class="row g-2 mb-3">
                                                                <div class="col-6">
                                                                    <label for="jabatan{{ $emp->id }}" class="form-label fw-semibold">Jabatan</label>
                                                                    <select name="jabatan" id="jabatan{{ $emp->id }}" class="form-select" required>
                                                                        <option value="assistant" {{ $emp->jabatan === 'assistant' ? 'selected' : '' }}>Asisten Boss</option>
                                                                        <option value="barista" {{ $emp->jabatan === 'barista' ? 'selected' : '' }}>Barista</option>
                                                                        <option value="cashier" {{ $emp->jabatan === 'cashier' ? 'selected' : '' }}>Kasir</option>
                                                                    </select>
                                                                </div>
                                                                <div class="col-6">
                                                                    <label for="status{{ $emp->id }}" class="form-label fw-semibold">Status Karyawan</label>
                                                                    <select name="status" id="status{{ $emp->id }}" class="form-select" required>
                                                                        <option value="aktif" {{ $emp->status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                                                        <option value="nonaktif" {{ $emp->status === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="row g-2 mb-3">
                                                                <div class="col-6">
                                                                    <label for="nomor_hp{{ $emp->id }}" class="form-label fw-semibold">Nomor HP</label>
                                                                    <input type="text" name="nomor_hp" id="nomor_hp{{ $emp->id }}" class="form-control" value="{{ old('nomor_hp', $emp->nomor_hp) }}" required>
                                                                </div>
                                                                <div class="col-6">
                                                                    <label for="gaji{{ $emp->id }}" class="form-label fw-semibold">Gaji (Rp)</label>
                                                                    <input type="number" name="gaji" id="gaji{{ $emp->id }}" class="form-control" value="{{ old('gaji', $emp->gaji) }}" required>
                                                                </div>
                                                            </div>

                                                            <div class="mb-3">
                                                                <label for="tanggal_masuk{{ $emp->id }}" class="form-label fw-semibold">Tanggal Masuk</label>
                                                                <input type="date" name="tanggal_masuk" id="tanggal_masuk{{ $emp->id }}" class="form-control" value="{{ old('tanggal_masuk', $emp->tanggal_masuk) }}" required>
                                                            </div>

                                                            <div class="mb-3">
                                                                <label for="alamat{{ $emp->id }}" class="form-label fw-semibold">Alamat Lengkap</label>
                                                                <textarea name="alamat" id="alamat{{ $emp->id }}" class="form-control" rows="2" required>{{ old('alamat', $emp->alamat) }}</textarea>
                                                            </div>

                                                            <div class="mb-3">
                                                                <label for="foto{{ $emp->id }}" class="form-label fw-semibold">Ganti Foto Profil (Opsional)</label>
                                                                <input type="file" name="foto" id="foto{{ $emp->id }}" class="form-control" accept="image/*" onchange="previewImageEdit(this, {{ $emp->id }})">
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer bg-light">
                                                            <button type="button" class="btn btn-secondary rounded" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-coffee rounded"><i class="fa-solid fa-floppy-disk me-1"></i> Simpan Perubahan</button>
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

<!-- Add Employee Modal -->
<div class="modal fade" id="addKaryawanModal" tabindex="-1" aria-labelledby="addLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-coffee text-cream">
                <h5 class="modal-title fw-bold" id="addLabel"><i class="fa-solid fa-user-plus me-2"></i> Tambah Karyawan Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('karyawan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4 text-start">
                    <div class="mb-3">
                        <label for="add_nama_karyawan" class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama_karyawan" id="add_nama_karyawan" class="form-control" placeholder="Ketik nama lengkap" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label for="add_jenis_kelamin" class="form-label fw-semibold">Jenis Kelamin</label>
                            <select name="jenis_kelamin" id="add_jenis_kelamin" class="form-select" required>
                                <option value="" disabled selected>Pilih Gender</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label for="add_tanggal_lahir" class="form-label fw-semibold">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" id="add_tanggal_lahir" class="form-control" required>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label for="add_jabatan" class="form-label fw-semibold">Jabatan</label>
                            <select name="jabatan" id="add_jabatan" class="form-select" required>
                                <option value="" disabled selected>Pilih Jabatan</option>
                                <option value="assistant">Asisten Boss</option>
                                <option value="barista">Barista</option>
                                <option value="cashier">Kasir</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label for="add_status" class="form-label fw-semibold">Status Karyawan</label>
                            <select name="status" id="add_status" class="form-select" required>
                                <option value="aktif" selected>Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label for="add_nomor_hp" class="form-label fw-semibold">Nomor HP</label>
                            <input type="text" name="nomor_hp" id="add_nomor_hp" class="form-control" placeholder="Ketik nomor HP" required>
                        </div>
                        <div class="col-6">
                            <label for="add_gaji" class="form-label fw-semibold">Gaji (Rp)</label>
                            <input type="number" name="gaji" id="add_gaji" class="form-control" placeholder="Ketik nominal gaji" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="add_tanggal_masuk" class="form-label fw-semibold">Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk" id="add_tanggal_masuk" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="add_alamat" class="form-label fw-semibold">Alamat Lengkap</label>
                        <textarea name="alamat" id="add_alamat" class="form-control" rows="2" placeholder="Ketik alamat lengkap" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="add_foto" class="form-label fw-semibold">Foto Profil (Opsional)</label>
                        <input type="file" name="foto" id="add_foto" class="form-control" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary rounded" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-coffee rounded"><i class="fa-solid fa-floppy-disk me-1"></i> Simpan Data Karyawan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#karyawanTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
            },
            pageLength: 10,
            responsive: true
        });
    });

    function previewImageEdit(input, id) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#photo-preview-edit-' + id).attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function confirmDelete(id, name) {
        Swal.fire({
            title: 'Hapus Data Karyawan?',
            text: "Karyawan '" + name + "' akan dihapus dari sistem. Tindakan ini tidak mempengaruhi akun login.",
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
