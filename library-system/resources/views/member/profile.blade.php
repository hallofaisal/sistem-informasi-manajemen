@extends('layouts.app')

@section('content')
<div class="container fade-in">
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="fw-800 text-dark mb-0">Profil Saya</h1>
                <a href="{{ route('member.dashboard') }}" class="btn btn-light rounded-4 px-4 shadow-sm border-0">
                    <i class="fas fa-chevron-left me-2"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <!-- Profile Info Card -->
            <div class="glass-card mb-4 overflow-hidden border-0">
                <div class="profile-header-pattern"></div>
                <div class="card-body text-center profile-avatar-container">
                    <div class="profile-avatar mx-auto d-flex align-items-center justify-content-center">
                        <i class="fas fa-user-circle fa-5x text-primary bg-opacity-10"></i>
                    </div>
                    
                    <div class="mt-4">
                        <span class="badge {{ $member->status == 'active' ? 'bg-success' : 'bg-danger' }} mb-3 px-3 py-2 rounded-pill shadow-sm">
                            <i class="fas {{ $member->status == 'active' ? 'fa-check-circle' : 'fa-times-circle' }} me-1"></i>
                            {{ strtoupper($member->status) }}
                        </span>
                        <h3 class="fw-800 text-dark mb-1">{{ $user->name }}</h3>
                        <p class="text-primary fw-700 mb-0 ls-1">{{ $member->member_code }}</p>
                        <p class="text-muted small">Bergabung sejak {{ $member->join_date->format('M Y') }}</p>
                    </div>
                </div>
                
                <div class="px-4 pb-4">
                    <div class="d-grid gap-3">
                        <div class="p-3 bg-light bg-opacity-50 rounded-4 border-0">
                            <label class="text-muted small d-block mb-1 text-uppercase fw-700 ls-1">Email</label>
                            <div class="fw-600 text-truncate"><i class="far fa-envelope text-primary me-2"></i>{{ $user->email }}</div>
                        </div>
                        <div class="p-3 bg-light bg-opacity-50 rounded-4 border-0">
                            <label class="text-muted small d-block mb-1 text-uppercase fw-700 ls-1">ID Siswa/NIK</label>
                            <div class="fw-600"><i class="far fa-id-card text-primary me-2"></i>{{ $member->student_id ?? '-' }}</div>
                        </div>
                        <div class="p-3 bg-light bg-opacity-50 rounded-4 border-0">
                            <label class="text-muted small d-block mb-1 text-uppercase fw-700 ls-1">No. Telepon</label>
                            <div class="fw-600"><i class="fas fa-phone-alt text-primary me-2"></i>{{ $user->phone ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <!-- Statistics Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="glass-card bg-premium-blue h-100 stat-card">
                        <div class="card-body d-flex align-items-center p-4">
                            <div class="bg-white bg-opacity-20 p-3 rounded-4 me-3">
                                <i class="fas fa-book-reader fa-2x"></i>
                            </div>
                            <div>
                                <h2 class="fw-800 mb-0">{{ $member->current_borrow }}</h2>
                                <p class="text-white text-opacity-80 small mb-0 fw-600">Pinjaman Aktif</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-card bg-premium-teal h-100 stat-card">
                        <div class="card-body d-flex align-items-center p-4">
                            <div class="bg-white bg-opacity-20 p-3 rounded-4 me-3">
                                <i class="fas fa-bookmark fa-2x"></i>
                            </div>
                            <div>
                                <h2 class="fw-800 mb-0">{{ $member->borrowings()->count() }}</h2>
                                <p class="text-white text-opacity-80 small mb-0 fw-600">Total Dibaca</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-card {{ $member->unpaidFines()->count() > 0 ? 'bg-premium-rose' : 'bg-light' }} h-100 stat-card">
                        <div class="card-body d-flex align-items-center p-4">
                            <div class="{{ $member->unpaidFines()->count() > 0 ? 'bg-white bg-opacity-20' : 'bg-danger-subtle text-danger' }} p-3 rounded-4 me-3">
                                <i class="fas fa-wallet fa-2x"></i>
                            </div>
                            <div>
                                <h2 class="fw-800 mb-0 {{ $member->unpaidFines()->count() > 0 ? '' : 'text-danger' }}">
                                    Rp {{ number_format($member->unpaidFines()->sum('amount'), 0, ',', '.') }}
                                </h2>
                                <p class="{{ $member->unpaidFines()->count() > 0 ? 'text-white text-opacity-80' : 'text-muted' }} small mb-0 fw-600">Total Denda</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detailed Info -->
            <div class="glass-card border-0 mb-4">
                <div class="card-header bg-transparent py-4 border-0 px-4">
                    <h5 class="fw-800 text-dark mb-0 d-flex align-items-center">
                        <span class="bg-primary bg-opacity-10 p-2 rounded-3 me-3">
                            <i class="fas fa-shield-alt text-primary"></i>
                        </span>
                        Detail Keanggotaan
                    </h5>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="row gy-4">
                        <div class="col-md-6 border-bottom border-light pb-3">
                            <label class="text-muted small d-block mb-1 text-uppercase fw-700 ls-1">Batas Kuota Pinjam</label>
                            <span class="fw-700 text-dark fs-5">{{ $member->max_borrow }} Buku</span>
                            <p class="text-muted small mb-0">Total buku dipegang sekaligus</p>
                        </div>
                        <div class="col-md-6 border-bottom border-light pb-3">
                            <label class="text-muted small d-block mb-1 text-uppercase fw-700 ls-1">Masa Berlaku Akun</label>
                            <span class="fw-700 text-dark fs-5">
                                @if($member->expired_date)
                                    {{ $member->expired_date->format('d M Y') }}
                                @else
                                    Account Permanent
                                @endif
                            </span>
                            <p class="text-muted small mb-0">Status: <span class="text-success fw-600">Aktif</span></p>
                        </div>
                        <div class="col-md-12 pt-2">
                            <label class="text-muted small d-block mb-1 text-uppercase fw-700 ls-1">Alamat Domisili</label>
                            <div class="p-3 bg-light bg-opacity-50 rounded-4">
                                <p class="text-dark fw-600 mb-0">{{ $user->address ?? 'Informasi alamat belum ditambahkan.' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Help Banner -->
            <div class="glass-card border-0" style="background: linear-gradient(to right, #6366f1, #818cf8); color: white;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-20 p-3 rounded-circle me-4">
                            <i class="fas fa-info-circle fa-2x"></i>
                        </div>
                        <div>
                            <h5 class="fw-800 mb-1">Butuh Bantuan?</h5>
                            <p class="mb-0 text-white text-opacity-90">Untuk perubahan data nama, email, atau identitas lainnya, silakan hubungi <span class="fw-700">Petugas Perpustakaan</span> di meja utama.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .fw-800 { font-weight: 800; }
    .fw-700 { font-weight: 700; }
    .fw-600 { font-weight: 600; }
    .ls-1 { letter-spacing: 0.05em; }
</style>
@endsection
