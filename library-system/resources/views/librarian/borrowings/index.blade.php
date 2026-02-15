@extends('layouts.app')

@section('content')
<div class="container fade-in">
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="fw-800 text-dark mb-1">Panel Peminjaman</h1>
                    <p class="text-muted fw-600 mb-0">Kelola permintaan sirkulasi buku dari anggota perpustakaan.</p>
                </div>
                <div class="badge bg-premium-teal rounded-pill px-4 py-2 fw-700">
                    <i class="fas fa-sync-alt me-2"></i> Real-time Update
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Row -->
    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="glass-card p-4 border-0 bg-primary bg-opacity-10">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-primary me-3 shadow-sm">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <h6 class="text-muted fw-800 small text-uppercase mb-0 ls-1">Permintaan Pending</h6>
                        <h2 class="fw-800 text-primary mb-0">{{ $pending_borrowings->count() }}</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="glass-card p-4 border-0 bg-success bg-opacity-10">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-success me-3 shadow-sm">
                        <i class="fas fa-book-reader"></i>
                    </div>
                    <div>
                        <h6 class="text-muted fw-800 small text-uppercase mb-0 ls-1">Peminjaman Aktif</h6>
                        <h2 class="fw-800 text-success mb-0">{{ $active_borrowings->count() }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="glass-card border-0 shadow-sm overflow-hidden">
        <div class="card-header bg-white border-light p-0">
            <ul class="nav nav-tabs nav-fill border-0" id="borrowingTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active py-4 fw-800 text-uppercase ls-1 border-0 rounded-0" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button" role="tab">
                        <i class="fas fa-inbox me-2"></i> Permintaan Masuk
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link py-4 fw-800 text-uppercase ls-1 border-0 rounded-0" id="active-tab" data-bs-toggle="tab" data-bs-target="#active" type="button" role="tab">
                        <i class="fas fa-check-circle me-2"></i> Peminjaman Aktif
                    </button>
                </li>
            </ul>
        </div>
        <div class="card-body p-0">
            <div class="tab-content" id="borrowingTabsContent">
                <!-- Pending Requests Tab -->
                <div class="tab-pane fade show active" id="pending" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">ANGGOTA</th>
                                    <th>BUKU</th>
                                    <th>TANGGAL REQUEST</th>
                                    <th class="text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pending_borrowings as $pending)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-800 text-dark">{{ $pending->member->user->name }}</div>
                                            <div class="text-muted fs-8">{{ $pending->member->member_code }}</div>
                                        </td>
                                        <td>
                                            <div class="fw-700 text-primary small text-truncate" style="max-width: 250px;">{{ $pending->book->title }}</div>
                                            <div class="badge bg-light text-muted fw-600">{{ $pending->book->category->name }}</div>
                                        </td>
                                        <td>
                                            <div class="fw-600 text-dark small">{{ $pending->created_at->format('d M Y') }}</div>
                                            <div class="text-muted fs-8">{{ $pending->created_at->format('H:i') }} WIB</div>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <form action="{{ route('librarian.borrowings.approve', $pending) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 fw-800 shadow-sm border-0">
                                                        <i class="fas fa-check me-1"></i> Terima
                                                    </button>
                                                </form>
                                                <form action="{{ route('librarian.borrowings.reject', $pending) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-800 shadow-sm" onclick="return confirm('Tolak permintaan ini?')">
                                                        <i class="fas fa-times me-1"></i> Tolak
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5">
                                            <div class="opacity-25 py-4">
                                                <i class="fas fa-envelope-open fa-4x text-muted mb-3"></i>
                                                <h6 class="fw-800 text-muted">Tidak ada permintaan peminjaman baru</h6>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Active Borrowings Tab -->
                <div class="tab-pane fade" id="active" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">KODE</th>
                                    <th>ANGGOTA</th>
                                    <th>BUKU</th>
                                    <th>MASA PINJAM</th>
                                    <th class="text-center">STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($active_borrowings as $active)
                                    <tr>
                                        <td class="ps-4 fw-800 text-primary small">{{ $active->borrow_code }}</td>
                                        <td>
                                            <div class="fw-800 text-dark small">{{ $active->member->user->name }}</div>
                                        </td>
                                        <td>
                                            <div class="fw-600 text-dark small text-truncate" style="max-width: 200px;">{{ $active->book->title }}</div>
                                        </td>
                                        <td>
                                            <div class="small fw-700 text-dark">{{ $active->borrow_date->format('d/m/Y') }}</div>
                                            <div class="text-muted fs-8 text-danger fw-700">Tempo: {{ $active->due_date->format('d/m/Y') }}</div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 fw-700">DIPINJAM</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <div class="opacity-25 py-4">
                                                <i class="fas fa-book fa-4x text-muted mb-3"></i>
                                                <h6 class="fw-800 text-muted">Belum ada peminjaman aktif</h6>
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
    
    .nav-tabs .nav-link {
        color: #64748b;
        background: #f8fafc;
        transition: all 0.3s;
    }
    
    .nav-tabs .nav-link.active {
        background: white !important;
        color: #6366f1 !important;
        border-bottom: 3px solid #6366f1 !important;
    }

    .icon-box {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.25rem;
    }
</style>
@endsection
