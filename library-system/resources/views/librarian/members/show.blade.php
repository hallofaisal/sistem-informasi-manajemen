@extends('layouts.app')

@section('content')
<div class="container fade-in">
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="fw-800 text-dark mb-1">Profil Detail Anggota (Librarian)</h1>
                    <p class="text-muted fw-600 mb-0">Informasi komprehensif mengenai data pribadi dan statistik peminjaman member.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route($prefix . '.members.edit', $member) }}" class="btn btn-warning rounded-pill px-4 fw-800 shadow-sm border-0">
                        <i class="fas fa-edit me-2"></i> Edit Data
                    </a>
                    <a href="{{ route($prefix . '.members.index') }}" class="btn btn-light rounded-pill px-4 border-0 shadow-sm fw-700">
                        <i class="fas fa-arrow-left me-2"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Sidebar Profile -->
        <div class="col-md-4">
            <div class="glass-card border-0 shadow-sm overflow-hidden text-center p-5 mb-4">
                <div class="position-relative d-inline-block mb-4">
                    <div class="avatar-xl bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center fw-800 shadow-sm mx-auto">
                        <span style="font-size: 3rem;">{{ substr($member->user->name, 0, 1) }}</span>
                    </div>
                    <div class="position-absolute bottom-0 end-0">
                        <span class="badge {{ $member->status == 'active' ? 'bg-success' : 'bg-danger' }} rounded-pill border border-4 border-white px-3 py-2 fw-800">
                            {{ strtoupper($member->status) }}
                        </span>
                    </div>
                </div>
                <h3 class="fw-800 text-dark mb-1">{{ $member->user->name }}</h3>
                <p class="text-primary fw-700 mb-4 ls-1">{{ $member->member_code }}</p>
                
                <hr class="my-4 opacity-5">
                
                <div class="text-start">
                    <div class="mb-3">
                        <label class="text-muted fs-8 fw-800 text-uppercase ls-1 d-block mb-1">Email</label>
                        <div class="fw-700 text-dark small"><i class="fas fa-envelope me-2 text-info opacity-50"></i>{{ $member->user->email }}</div>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted fs-8 fw-800 text-uppercase ls-1 d-block mb-1">ID Pelajar / MHS</label>
                        <div class="fw-700 text-dark small"><i class="fas fa-id-card me-2 text-info opacity-50"></i>{{ $member->student_id ?? 'N/A' }}</div>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted fs-8 fw-800 text-uppercase ls-1 d-block mb-1">Telepon</label>
                        <div class="fw-700 text-dark small"><i class="fas fa-phone-alt me-2 text-info opacity-50"></i>{{ $member->user->phone ?? '-' }}</div>
                    </div>
                    <div class="mb-0">
                        <label class="text-muted fs-8 fw-800 text-uppercase ls-1 d-block mb-1">Alamat</label>
                        <div class="fw-700 text-dark small"><i class="fas fa-map-marker-alt me-2 text-info opacity-50"></i>{{ $member->user->address ?? '-' }}</div>
                    </div>
                </div>
            </div>

            <!-- Join Date Card -->
            <div class="glass-card bg-premium-teal text-white p-4 border-0">
                <div class="d-flex align-items-center">
                    <i class="fas fa-calendar-alt fa-2x me-3 opacity-50"></i>
                    <div>
                        <div class="fw-700 opacity-80 small">Bergabung Sejak</div>
                        <div class="fw-800 fs-5">{{ $member->join_date->format('d M Y') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content (History & Stats) -->
        <div class="col-md-8">
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="glass-card border-0 p-4 h-100 shadow-sm">
                        <div class="d-flex align-items-center mb-2">
                            <div class="bg-info bg-opacity-10 text-info p-3 rounded-4 me-3">
                                <i class="fas fa-book-reader fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="text-muted fw-800 mb-0 small text-uppercase ls-1">Aktif Meminjam</h6>
                                <h2 class="fw-800 text-dark mb-0">{{ $member->current_borrow }}</h2>
                            </div>
                        </div>
                        <p class="text-muted small mb-0 fw-600">Terbatas maks {{ $member->max_borrow }} buku</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="glass-card border-0 p-4 h-100 shadow-sm">
                        <div class="d-flex align-items-center mb-2">
                            <div class="bg-success bg-opacity-10 text-success p-3 rounded-4 me-3">
                                <i class="fas fa-check-double fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="text-muted fw-800 mb-0 small text-uppercase ls-1">Total Dibaca</h6>
                                <h2 class="fw-800 text-dark mb-0">{{ $member->borrowings->count() }}</h2>
                            </div>
                        </div>
                        <p class="text-muted small mb-0 fw-600">Seluruh riwayat literasi</p>
                    </div>
                </div>
            </div>

            <div class="glass-card border-0 overflow-hidden shadow-sm">
                <div class="card-header bg-white py-4 px-4 border-light d-flex justify-content-between align-items-center">
                    <h5 class="fw-800 text-dark mb-0">Riwayat Peminjaman Lengkap</h5>
                    <span class="badge bg-light text-primary rounded-pill px-3 py-2 fw-700">Database Real-time</span>
                </div>
                <div class="card-body px-0 pt-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">JUDUL BUKU</th>
                                    <th>PINJAM</th>
                                    <th>JATUH TEMPO</th>
                                    <th class="text-center">STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($member->borrowings as $borrowing)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-800 text-dark small text-truncate" style="max-width: 250px;">{{ $borrowing->book->title }}</div>
                                            <div class="text-muted fs-8">ISBN: {{ $borrowing->book->isbn }}</div>
                                        </td>
                                        <td>
                                            <div class="fw-600 text-dark small">{{ $borrowing->borrow_date->format('d M Y') }}</div>
                                        </td>
                                        <td>
                                            <div class="fw-800 text-primary small">{{ $borrowing->due_date->format('d/m/Y') }}</div>
                                        </td>
                                        <td class="text-center">
                                            @if($borrowing->status == 'borrowed')
                                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 fw-700">DIPINJAM</span>
                                            @elseif($borrowing->status == 'returned')
                                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1 fw-700">KEMBALI</span>
                                            @else
                                                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1 fw-700">TELAT</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5">
                                            <div class="opacity-25 py-4">
                                                <i class="fas fa-folder-open fa-4x text-muted mb-3"></i>
                                                <h6 class="fw-800 text-muted">Belum ada riwayat transaksi</h6>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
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
    .fs-8 { font-size: 0.75rem; }
    .ls-1 { letter-spacing: 1px; }
    .avatar-xl { width: 100px; height: 100px; }
    .bg-premium-teal { background: linear-gradient(135deg, #14b8a6 0%, #0d9488 100%); }
</style>
@endsection
