@extends('layouts.admin')

@section('title', 'Ubah Mutasi')
@section('page_title', 'Ubah Data Mutasi Stok')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('mutasi-stok.index') }}" class="text-coffee">Mutasi Stok</a></li>
    <li class="breadcrumb-item active" aria-current="page">Ubah</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8">
        <div class="card shadow-sm border-0 bg-white">
            <div class="card-header bg-white border-bottom p-3 d-flex align-items-center">
                <a href="{{ route('mutasi-stok.index') }}" class="btn btn-link text-decoration-none text-coffee p-0 me-3">
                    <i class="fa-solid fa-arrow-left fs-5"></i>
                </a>
                <h5 class="fw-bold mb-0 text-coffee"><i class="fa-solid fa-pen-to-square me-2"></i> Form Ubah Mutasi</h5>
            </div>
            <form action="{{ route('mutasi-stok.update', $mutation->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert" style="border-radius: 8px;">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Bahan Baku -->
                    <div class="mb-3">
                        <label for="bahan_baku_id" class="form-label fw-semibold text-coffee">Bahan Baku</label>
                        <select name="bahan_baku_id" id="bahan_baku_id" class="form-select" required>
                            <option value="" disabled>Pilih Bahan Baku</option>
                            @foreach ($bahanBaku as $bahan)
                                <option value="{{ $bahan->id }}" {{ old('bahan_baku_id', $mutation->bahan_baku_id) == $bahan->id ? 'selected' : '' }}>
                                    {{ $bahan->nama }} (Stok Saat Ini: {{ floatval($bahan->stok) }} {{ $bahan->satuan }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <!-- Tipe Mutasi -->
                        <div class="col-md-6 mb-3">
                            <label for="tipe" class="form-label fw-semibold text-coffee">Tipe Mutasi</label>
                            <select name="tipe" id="tipe" class="form-select" required>
                                <option value="masuk" {{ old('tipe', $mutation->tipe) === 'masuk' ? 'selected' : '' }}>Masuk (Menambah Stok)</option>
                                <option value="keluar" {{ old('tipe', $mutation->tipe) === 'keluar' ? 'selected' : '' }}>Keluar (Mengurangi Stok)</option>
                            </select>
                        </div>

                        <!-- Jumlah -->
                        <div class="col-md-6 mb-3">
                            <label for="jumlah" class="form-label fw-semibold text-coffee">Jumlah</label>
                            <div class="input-group">
                                <input type="number" name="jumlah" id="jumlah" min="0.01" step="0.01" class="form-control" value="{{ old('jumlah', floatval($mutation->jumlah)) }}" required placeholder="Contoh: 5">
                                <span class="input-group-text bg-light text-muted" id="satuanPlaceholder">Satuan</span>
                            </div>
                        </div>
                    </div>

                    <!-- Keterangan -->
                    <div class="mb-3">
                        <label for="keterangan" class="form-label fw-semibold text-coffee">Keterangan (Opsional)</label>
                        <textarea name="keterangan" id="keterangan" rows="3" class="form-control" placeholder="Contoh: Restock bahan bulanan, Barang rusak, dll">{{ old('keterangan', $mutation->keterangan) }}</textarea>
                    </div>
                </div>
                <div class="card-footer bg-light p-3 d-flex justify-content-end gap-2">
                    <a href="{{ route('mutasi-stok.index') }}" class="btn btn-secondary rounded">Batal</a>
                    <button type="submit" class="btn btn-coffee rounded">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectBahan = document.getElementById('bahan_baku_id');
        const spanSatuan = document.getElementById('satuanPlaceholder');

        const bahanMap = {
            @foreach ($bahanBaku as $bahan)
                "{{ $bahan->id }}": "{{ $bahan->satuan }}",
            @endforeach
        };

        if (selectBahan) {
            selectBahan.addEventListener('change', function() {
                const selectedId = this.value;
                if (bahanMap[selectedId]) {
                    spanSatuan.innerText = bahanMap[selectedId];
                } else {
                    spanSatuan.innerText = 'Satuan';
                }
            });
            if (selectBahan.value) {
                selectBahan.dispatchEvent(new Event('change'));
            }
        }
    });
</script>
@endsection
