@extends('layouts.app')

@section('content')
<div class="container fade-in">
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="fw-800 text-dark mb-1">Registrasi Anggota Baru (Librarian)</h1>
                    <p class="text-muted fw-600 mb-0">Lengkapi formulir di bawah untuk mendaftarkan member baru ke sistem.</p>
                </div>
                <a href="{{ route($prefix . '.members.index') }}" class="btn btn-light rounded-pill px-4 border-0 shadow-sm fw-700">
                    <i class="fas fa-arrow-left me-2"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="glass-card border-0 shadow-sm overflow-hidden">
                <div class="card-header bg-premium-teal text-white py-4 px-4 border-0">
                    <h5 class="fw-800 mb-0"><i class="fas fa-user-plus me-2"></i> Formulir Data Anggota</h5>
                </div>
                <div class="card-body p-5">
                    <form action="{{ route($prefix . '.members.store') }}" method="POST">
                        @csrf

                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-800 text-muted small">NAMA LENGKAP</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-user"></i></span>
                                    <input type="text" class="form-control bg-light border-0 shadow-none fw-600 @error('name') is-invalid @enderror" 
                                           name="name" value="{{ old('name') }}" placeholder="Contoh: Ahmad Faisal" required>
                                </div>
                                @error('name') <div class="text-danger fs-8 fw-600 mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-800 text-muted small">ALAMAT EMAIL</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-envelope"></i></span>
                                    <input type="email" class="form-control bg-light border-0 shadow-none fw-600 @error('email') is-invalid @enderror" 
                                           name="email" value="{{ old('email') }}" placeholder="email@domain.com" required>
                                </div>
                                @error('email') <div class="text-danger fs-8 fw-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-800 text-muted small">KATA SANDI</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control bg-light border-0 shadow-none fw-600 @error('password') is-invalid @enderror" 
                                           name="password" placeholder="Minimal 8 karakter" required>
                                </div>
                                @error('password') <div class="text-danger fs-8 fw-600 mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-800 text-muted small">KONFIRMASI KATA SANDI</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-shield-alt"></i></span>
                                    <input type="password" class="form-control bg-light border-0 shadow-none fw-600" 
                                           name="password_confirmation" placeholder="Ulangi kata sandi" required>
                                </div>
                            </div>
                        </div>

                        <div class="alert bg-light border-0 rounded-4 p-4 mb-4">
                            <h6 class="fw-800 text-dark mb-3">Detail Keanggotaan</h6>
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-800 text-muted small">KODE ANGGOTA (SISTEM)</label>
                                    <input type="text" class="form-control bg-white border-0 shadow-sm fw-800 text-primary @error('member_code') is-invalid @enderror" 
                                           name="member_code" value="{{ old('member_code', 'MBR' . date('Ymd') . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT)) }}" required readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-800 text-muted small">ID PELAJAR / NIK</label>
                                    <input type="text" class="form-control bg-white border-0 shadow-sm fw-600 @error('student_id') is-invalid @enderror" 
                                           name="student_id" value="{{ old('student_id') }}" placeholder="Opsional (NIM/NIK)">
                                </div>
                            </div>
                        </div>

                        <div class="row g-4 mb-5">
                            <div class="col-md-6">
                                <label class="form-label fw-800 text-muted small">NO. TELEPON</label>
                                <input type="text" class="form-control bg-light border-0 shadow-none fw-600" 
                                       name="phone" value="{{ old('phone') }}" placeholder="Contoh: 08123456xxxx">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-800 text-muted small">ALAMAT DOMISILI</label>
                                <textarea class="form-control bg-light border-0 shadow-none fw-600" name="address" rows="1" placeholder="Alamat lengkap...">{{ old('address') }}</textarea>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="reset" class="btn btn-light rounded-pill px-4 fw-800 border-0">Reset Formulir</button>
                            <button type="submit" class="btn btn-premium px-5 py-2">
                                <i class="fas fa-save me-2"></i> Simpan Data Anggota
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .fw-800 { font-weight: 800; }
    .fw-700 { font-weight: 700; }
    .fw-600 { font-weight: 600; }
    .fs-8 { font-size: 0.75rem; }
    .bg-premium-teal { background: linear-gradient(135deg, #14b8a6 0%, #0d9488 100%); }
</style>
@endsection
