@extends('layouts.app')

@section('content')
<div class="container fade-in">
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="fw-800 text-dark mb-1">Perbarui Data Anggota (Librarian)</h1>
                    <p class="text-muted fw-600 mb-0">Modifikasi informasi profil dan status keanggotaan member.</p>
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
                <div class="card-header bg-premium-teal text-white py-4 px-4 border-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-800 mb-0"><i class="fas fa-user-edit me-2"></i> Edit Profil: {{ $member->user->name }}</h5>
                    <span class="badge bg-white text-primary rounded-pill px-3 fw-700">{{ $member->member_code }}</span>
                </div>
                <div class="card-body p-5">
                    <form action="{{ route($prefix . '.members.update', $member) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-800 text-muted small">NAMA LENGKAP</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-user"></i></span>
                                    <input type="text" class="form-control bg-light border-0 shadow-none fw-600 @error('name') is-invalid @enderror" 
                                           name="name" value="{{ old('name', $member->user->name) }}" required>
                                </div>
                                @error('name') <div class="text-danger fs-8 fw-600 mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-800 text-muted small">ALAMAT EMAIL</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-envelope"></i></span>
                                    <input type="email" class="form-control bg-light border-0 shadow-none fw-600 @error('email') is-invalid @enderror" 
                                           name="email" value="{{ old('email', $member->user->email) }}" required>
                                </div>
                                @error('email') <div class="text-danger fs-8 fw-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-800 text-muted small">PASSWORD BARU (OPSIONAL)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-key"></i></span>
                                    <input type="password" class="form-control bg-light border-0 shadow-none fw-600 @error('password') is-invalid @enderror" 
                                           name="password" placeholder="Kosongkan jika tidak diubah">
                                </div>
                                @error('password') <div class="text-danger fs-8 fw-600 mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-800 text-muted small">KONFIRMASI PASSWORD</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-check-shield"></i></span>
                                    <input type="password" class="form-control bg-light border-0 shadow-none fw-600" 
                                           name="password_confirmation" placeholder="Ulangi password baru">
                                </div>
                            </div>
                        </div>

                        <div class="alert bg-light border-0 rounded-4 p-4 mb-4">
                            <h6 class="fw-800 text-dark mb-3 text-uppercase small ls-1">Informasi Identitas & Status</h6>
                            <div class="row g-4">
                                <div class="col-md-4">
                                    <label class="form-label fw-800 text-muted small">KODE ANGGOTA</label>
                                    <input type="text" class="form-control bg-white border-0 shadow-sm fw-800 text-primary" 
                                           name="member_code" value="{{ old('member_code', $member->member_code) }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-800 text-muted small">ID PELAJAR / NIK</label>
                                    <input type="text" class="form-control bg-white border-0 shadow-sm fw-600" 
                                           name="student_id" value="{{ old('student_id', $member->student_id) }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-800 text-muted small">STATUS AKUN</label>
                                    <select class="form-select bg-white border-0 shadow-sm fw-700 text-dark" name="status">
                                        <option value="active" {{ old('status', $member->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                                        <option value="inactive" {{ old('status', $member->status) == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                                        <option value="suspended" {{ old('status', $member->status) == 'suspended' ? 'selected' : '' }}>Suspended</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row g-4 mb-5">
                            <div class="col-md-6">
                                <label class="form-label fw-800 text-muted small">NO. TELEPON / WA</label>
                                <input type="text" class="form-control bg-light border-0 shadow-none fw-600" 
                                       name="phone" value="{{ old('phone', $member->user->phone) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-800 text-muted small">ALAMAT LENGKAP</label>
                                <textarea class="form-control bg-light border-0 shadow-none fw-600" name="address" rows="1">{{ old('address', $member->user->address) }}</textarea>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route($prefix . '.members.index') }}" class="btn btn-light rounded-pill px-4 fw-800 border-0">Batalkan</a>
                            <button type="submit" class="btn btn-premium px-5 py-2 text-uppercase fw-800">
                                <i class="fas fa-sync-alt me-2"></i> Update Data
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
    .ls-1 { letter-spacing: 1px; }
    .bg-premium-teal { background: linear-gradient(135deg, #14b8a6 0%, #0d9488 100%); }
</style>
@endsection
