@extends('layouts.auth')

@section('content')
<div class="container">
    <div class="row justify-content-center min-vh-100 align-items-center">
        <div class="col-12 col-sm-8 col-md-6 col-lg-4">
            <div class="card shadow">
                <div class="card-body p-4">
                    <!-- 1. Judul diubah jadi Login Admin -->
                    <h2 class="text-center mb-4 fw-bold">Login Admin</h2>

                    <!-- Notifikasi jika email/password salah -->
                    @if(session('error'))
                        <div class="alert alert-danger small text-center mb-3">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email address</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                id="email" name="email" value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                id="password" name="password" required>
                            @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>

                    <hr class="my-3">

                    <!-- 2. Tombol Kembali ke Halaman Utama Katalog -->
                    <div class="text-center">
                        <a href="{{ route('home-page') }}" class="btn btn-outline-secondary w-100 btn-sm">
                            &laquo; Kembali ke Utama
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection