@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="auth-card">
    <div class="auth-logo">
        <i class="fa-solid fa-mug-hot"></i>
        <h2>Warkop Stencu</h2>
        <p>Sistem Informasi Penjualan & POS</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger border-0 bg-danger bg-opacity-25 text-white" role="alert" style="border-radius: 10px;">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <div class="input-group">
                <span class="input-group-text bg-transparent border-end-0 text-cream" style="border: 1.5px solid rgba(245, 235, 214, 0.15); border-radius: 10px 0 0 10px;">
                    <i class="fa-solid fa-envelope"></i>
                </span>
                <input type="email" name="email" id="email" class="form-control border-start-0" placeholder="nama@email.com" value="{{ old('email') }}" required style="border-radius: 0 10px 10px 0;">
            </div>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group">
                <span class="input-group-text bg-transparent border-end-0 text-cream" style="border: 1.5px solid rgba(245, 235, 214, 0.15); border-radius: 10px 0 0 10px;">
                    <i class="fa-solid fa-lock"></i>
                </span>
                <input type="password" name="password" id="password" class="form-control border-start-0" placeholder="••••••••" required style="border-radius: 0 10px 10px 0;">
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">
                    Ingat Saya
                </label>
            </div>
        </div>

        <button type="submit" class="btn btn-coffee w-100 mb-3">
            <i class="fa-solid fa-right-to-bracket me-2"></i> Masuk ke Sistem
        </button>
    </form>

    <div class="mt-4 p-3 border border-dashed border-secondary rounded" style="background: rgba(255, 255, 255, 0.02); border-style: dashed !important; border-color: rgba(245,235,214,0.15) !important;">
        <span class="text-xs text-cream fw-bold d-block mb-2 text-center" style="font-size: 0.75rem; letter-spacing: 0.5px; text-transform: uppercase;">
            Akun Demo / Uji Coba:
        </span>
        <div class="row g-2 text-center" style="font-size: 0.8rem;">
            <div class="col-4">
                <a href="javascript:void(0);" onclick="fillDemo('boss@stencu.com')" class="badge bg-dark text-decoration-none border border-secondary p-2 d-block text-cream hover-shadow">Boss</a>
            </div>
            <div class="col-4">
                <a href="javascript:void(0);" onclick="fillDemo('asisten@stencu.com')" class="badge bg-dark text-decoration-none border border-secondary p-2 d-block text-cream hover-shadow">Asisten</a>
            </div>
            <div class="col-4">
                <a href="javascript:void(0);" onclick="fillDemo('kasir@stencu.com')" class="badge bg-dark text-decoration-none border border-secondary p-2 d-block text-cream hover-shadow">Kasir</a>
            </div>
        </div>
        <div class="mt-2 text-center" style="font-size: 0.75rem; color: rgba(245, 235, 214, 0.5);">
            Password untuk semua akun: <code>password</code>
        </div>
    </div>
</div>

<script>
    function fillDemo(email) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = 'password';
    }
</script>
@endsection
