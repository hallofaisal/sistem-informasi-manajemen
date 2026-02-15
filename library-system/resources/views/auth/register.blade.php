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
                        <i class="fas fa-user-plus text-white"></i>
                    </div>
                    <span class="fw-700 fs-5 text-white">LibSys.</span>
                </div>
                <h2 class="display-6 fw-700 mb-4 text-white">Registrasi Anggota<br>Perpustakaan.</h2>
                <p class="text-white opacity-75 fw-500 mb-5">Bergabunglah dengan komunitas literasi kami. Akses katalog lengkap, pinjam buku secara mandiri, dan kelola aktivitas membaca Anda.</p>
                
                <div class="p-4 rounded-3 border border-dashed border-white border-opacity-25 bg-white bg-opacity-5">
                    <h6 class="text-white fw-700 mb-2 small"><i class="fas fa-info-circle me-2"></i> Ketentuan Pendaftaran</h6>
                    <p class="text-white text-opacity-70 small mb-0 fw-500">Gunakan alamat email aktif. Setelah mendaftar, Anda dapat langsung melakukan pencarian buku dan mengajukan permintaan peminjaman.</p>
                </div>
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
                <h3 class="fw-700 text-slate-900 mb-1">Buat Akun Baru</h3>
                <p class="text-slate-500 small fw-500">Lengkapi formulir di bawah untuk mendaftar.</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <label for="name" class="auth-label">Nama Lengkap</label>
                    <input id="name" type="text" class="form-control auth-input @error('name') is-invalid @enderror" 
                           name="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                           placeholder="Jhon Doe">
                    @error('name')
                        <span class="invalid-feedback fw-600" role="alert">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="auth-label">Alamat Email</label>
                    <input id="email" type="email" class="form-control auth-input @error('email') is-invalid @enderror" 
                           name="email" value="{{ old('email') }}" required autocomplete="email"
                           placeholder="email@example.com">
                    @error('email')
                        <span class="invalid-feedback fw-600" role="alert">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="row gx-3">
                    <div class="col-md-6 mb-3">
                        <label for="password" class="auth-label">Kata Sandi</label>
                        <input id="password" type="password" class="form-control auth-input @error('password') is-invalid @enderror" 
                               name="password" required autocomplete="new-password"
                               placeholder="••••••••">
                        @error('password')
                            <span class="invalid-feedback fw-600" role="alert">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="password-confirm" class="auth-label">Konfirmasi</label>
                        <input id="password-confirm" type="password" class="form-control auth-input" 
                               name="password_confirmation" required autocomplete="new-password"
                               placeholder="••••••••">
                    </div>
                </div>

                <div class="mb-4 pt-2">
                    <button type="submit" class="btn btn-auth">
                        Daftar Jetzt
                    </button>
                </div>

                <div class="auth-footer-text">
                    Sudah memiliki akun? <a href="{{ route('login') }}">Masuk Disini</a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .text-slate-900 { color: #0f172a; }
    .text-slate-500 { color: #64748b; }
    .border-dashed { border-style: dashed !important; }
    .fw-500 { font-weight: 500; }
</style>
@endsection
