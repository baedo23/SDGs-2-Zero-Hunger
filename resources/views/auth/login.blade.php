@extends('layouts.app')

@section('content')
<div class="row justify-content-center align-items-center min-vh-75 py-4">
    <div class="col-md-5">
        <div class="card-modern p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="brand-icon mx-auto mb-3" style="width: 48px; height: 48px; font-size: 1.4rem;">
                    <i class="bi bi-heart-pulse-fill"></i>
                </div>
                <h4 class="fw-bold mb-1">Masuk ke FoodSave</h4>
                <p class="text-muted small">Platform Penyelamatan Surplus Makanan & Dampak CSR</p>
            </div>

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Alamat Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="nama@foodsave.id" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kata Sandi</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-emerald w-100 py-2 mt-2">Masuk ke Dashboard</button>
            </form>

            <div class="text-center small mt-4">
                Belum terdaftar? <a href="{{ route('register') }}" class="text-success fw-semibold text-decoration-none">Daftar Akun Baru</a>
            </div>

            <div class="bg-light border rounded-3 p-3 mt-4 small">
                <div class="fw-semibold text-dark mb-1">Akun Demo (Sandi: <code>password</code>)</div>
                <div class="text-muted">Admin: <code>admin@foodsave.id</code></div>
                <div class="text-muted">Mitra: <code>roti@foodsave.id</code></div>
                <div class="text-muted">Panti: <code>panti@foodsave.id</code></div>
            </div>
        </div>
    </div>
</div>
@endsection