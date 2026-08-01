@extends('layouts.pos')

@section('styles')
<style>
    .pos-profile-content {
        padding: 30px;
        overflow-y: auto;
        width: 100%;
        height: 100%;
    }
</style>
@endsection

@section('content')
<div class="pos-profile-content">
    <div class="mb-4">
        <h4 class="fw-bold mb-1 text-coffee"><i class="fa-solid fa-user-gear me-2"></i> Profil Saya (Kasir)</h4>
        <p class="text-muted mb-0 small">Ubah pengaturan akun dan kredensial login Anda.</p>
    </div>

    <div class="row">
        <!-- User Avatar Info -->
        <div class="col-12 col-md-4 mb-4">
            <div class="card shadow-sm border-0 bg-white text-center p-4">
                <div class="my-3">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=4e3629&color=f5ebd6&size=120" alt="Avatar User" class="rounded-circle shadow border border-3 border-secondary border-opacity-25" style="width: 120px; height: 120px; object-fit: cover;">
                </div>
                <h4 class="fw-bold mb-1 text-coffee">{{ $user->name }}</h4>
                <span class="badge bg-secondary p-2 text-uppercase mb-3" style="letter-spacing: 0.5px; font-size: 0.75rem;">
                    Kasir Toko
                </span>
                <hr class="w-100 my-3">
                <div class="text-start text-muted small px-2">
                    <p class="mb-1"><i class="fa-solid fa-envelope me-2 text-coffee"></i> {{ $user->email }}</p>
                    <p class="mb-0"><i class="fa-solid fa-clock me-2 text-coffee"></i> Terdaftar sejak: {{ $user->created_at->translatedFormat('d F Y') }}</p>
                </div>
            </div>
        </div>

        <!-- Edit Profile Form -->
        <div class="col-12 col-md-8">
            <div class="card shadow-sm border-0 bg-white">
                <div class="card-header bg-white border-bottom p-3">
                    <h5 class="fw-bold mb-0 text-coffee"><i class="fa-solid fa-user-gear me-2"></i> Perbarui Detail Profil</h5>
                </div>
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    <div class="card-body p-4">
                        @if ($errors->any())
                            <div class="alert alert-danger border-0 bg-danger bg-opacity-25 text-danger" role="alert" style="border-radius: 10px;">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row">
                            <!-- Name field -->
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                            </div>
                            
                            <!-- Email field -->
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-semibold">Alamat Email</label>
                                <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                            </div>
                            
                            <div class="col-12 my-3">
                                <hr>
                                <span class="text-xs fw-bold text-coffee text-uppercase d-block mb-2" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                                    Ganti Password (Kosongkan jika tidak ingin mengubah)
                                </span>
                            </div>

                            <!-- Password fields -->
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label fw-semibold">Password Baru</label>
                                <input type="password" name="password" id="password" class="form-control" placeholder="Minimal 8 karakter">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Ketik ulang password baru">
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-light p-3 d-flex justify-content-end">
                        <button type="submit" class="btn btn-coffee px-4 rounded-3"><i class="fa-solid fa-floppy-disk me-1"></i> Simpan Profil</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
