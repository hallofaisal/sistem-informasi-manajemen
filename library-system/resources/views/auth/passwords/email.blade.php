@extends('layouts.app')

@section('content')
<style>
    nav, footer { display: none !important; }
    main { padding: 0 !important; margin: 0 !important; }
</style>

<div class="auth-wrapper">
    <div class="auth-card fade-in" style="max-width: 500px;">
        <div class="auth-form-side">
            <div class="mb-4 text-center">
                <a href="{{ url('/') }}" class="auth-logo">
                    Lib<span>Sys.</span>
                </a>
            </div>
            
            <div class="mb-5 text-center">
                <h3 class="fw-700 text-slate-900 mb-1">Reset Kata Sandi</h3>
                <p class="text-slate-500 small fw-500">Masukkan email Anda untuk menerima tautan pemulihan kata sandi.</p>
            </div>

            @if (session('status'))
                <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 small fw-600" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="mb-5">
                    <label for="email" class="auth-label">Alamat Email</label>
                    <input id="email" type="email" class="form-control auth-input @error('email') is-invalid @enderror" 
                           name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                           placeholder="nama@example.com">
                    @error('email')
                        <span class="invalid-feedback fw-600" role="alert">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="d-grid mb-4">
                    <button type="submit" class="btn btn-auth">
                        Kirim Tautan Reset
                    </button>
                </div>

                <div class="auth-footer-text">
                    Kembali ke halaman <a href="{{ route('login') }}">Masuk</a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .text-slate-900 { color: #0f172a; }
    .text-slate-500 { color: #64748b; }
    .fw-500 { font-weight: 500; }
</style>
@endsection
