@extends('layouts.app')

@section('content')
<style>
    nav, footer { display: none !important; }
    main { padding: 0 !important; margin: 0 !important; }
</style>

<div class="auth-wrapper">
    <div class="auth-card fade-in">
        <!-- Left Side -->
        <div class="auth-image-side">
            <div class="auth-image-content">
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-primary p-2 rounded-3 me-3">
                        <i class="fas fa-book-reader text-white"></i>
                    </div>
                    <span class="fw-700 fs-5 text-white">LibSys.</span>
                </div>
                <h2 class="display-6 fw-700 mb-4 text-white">Solusi Manajemen<br>Perpustakaan Digital.</h2>
                <p class="text-white opacity-75 fw-500 mb-5">Kelola koleksi, automasi sirkulasi, dan pantau laporan operasional dalam satu platform terintegrasi yang efisien.</p>
                
                <ul class="list-unstyled text-white opacity-75 fw-500 small">
                    <li class="mb-2"><i class="fas fa-check-circle me-2 text-primary"></i> Real-time Book Tracking</li>
                    <li class="mb-2"><i class="fas fa-check-circle me-2 text-primary"></i> Automated Member Reports</li>
                    <li><i class="fas fa-check-circle me-2 text-primary"></i> Digital Circulation Management</li>
                </ul>
            </div>
        </div>

        <!-- Right Side -->
        <div class="auth-form-side">
            <div class="mb-4 text-center text-lg-start">
                <a href="{{ url('/') }}" class="auth-logo">
                    Lib<span>Sys.</span>
                </a>
            </div>
            
            <div class="mb-4">
                <h3 class="fw-700 text-slate-900 mb-1">Masuk ke Sistem</h3>
                <p class="text-slate-500 small fw-500">Gunakan akun kredensial Anda untuk mengakses panel.</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="auth-label">Alamat Email</label>
                    <input id="email" type="email" class="form-control auth-input @error('email') is-invalid @enderror" 
                           name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                           placeholder="admin@library.com">
                    @error('email')
                        <span class="invalid-feedback fw-600" role="alert">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="password" class="auth-label mb-0">Kata Sandi</label>
                        @if (Route::has('password.request'))
                            <a class="text-xs text-primary fw-600 text-decoration-none" href="{{ route('password.request') }}">
                                Lupa sandi?
                            </a>
                        @endif
                    </div>
                    <input id="password" type="password" class="form-control auth-input @error('password') is-invalid @enderror" 
                           name="password" required autocomplete="current-password"
                           placeholder="••••••••">
                    @error('password')
                        <span class="invalid-feedback fw-600" role="alert">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" 
                               {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label text-slate-500 small fw-500" for="remember">
                            Tetap masuk selama 30 hari
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-auth">
                    Masuk Sekarang
                </button>

                @if (Route::has('register'))
                    <div class="auth-footer-text">
                        Belum memiliki akses? <a href="{{ route('register') }}">Daftar Anggota</a>
                    </div>
                @endif
            </form>
        </div>
    </div>
</div>

<style>
    .text-slate-900 { color: #0f172a; }
    .text-slate-500 { color: #64748b; }
    .text-xs { font-size: 0.75rem; }
    .fw-500 { font-weight: 500; }
</style>
@endsection
