@extends('layouts.app')

@section('content')
<div class="container fade-in">
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="glass-card bg-premium-blue p-5 text-white border-0 overflow-hidden position-relative">
                <div class="position-absolute top-0 end-0 p-5 opacity-10">
                    <i class="fas fa-user-shield fa-10x"></i>
                </div>
                <div class="position-relative z-index-10">
                    <h1 class="fw-800 mb-2">Panel Administrator</h1>
                    <p class="mb-0 text-white text-opacity-80 fs-5 fw-600">
                        Selamat datang kembali, <span class="text-warning fw-800">{{ Auth::user()->name }}</span>. 
                        Sistem berjalan optimal dengan <span class="badge bg-success rounded-pill px-3">Status: Online</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Statistics Grid -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="glass-card p-4 h-100 border-0 stat-card">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-4 me-3">
                        <i class="fas fa-book fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-muted fw-700 small mb-0 fs-7">TOTAL BUKU</h6>
                        <h2 class="fw-800 mb-0">{{ $stats['total_books'] }}</h2>
                    </div>
                </div>
                <div class="mt-auto">
                    <span class="text-success small fw-700"><i class="fas fa-check-circle me-1"></i>{{ $stats['books_available'] }} Tersedia</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card p-4 h-100 border-0 stat-card">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-success bg-opacity-10 text-success p-3 rounded-4 me-3">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-muted fw-700 small mb-0 fs-7">TOTAL ANGGOTA</h6>
                        <h2 class="fw-800 mb-0">{{ $stats['total_members'] }}</h2>
                    </div>
                </div>
                <div class="mt-auto">
                    <span class="text-primary small fw-700"><i class="fas fa-user-plus me-1"></i>Member Aktif</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card p-4 h-100 border-0 stat-card">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-4 me-3">
                        <i class="fas fa-exchange-alt fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-muted fw-700 small mb-0 fs-7">PINJAMAN AKTIF</h6>
                        <h2 class="fw-800 mb-0">{{ $stats['active_borrowings'] }}</h2>
                    </div>
                </div>
                <div class="mt-auto">
                    <span class="text-danger small fw-700"><i class="fas fa-clock me-1"></i>{{ $stats['overdue_borrowings'] }} Terlambat</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card p-4 h-100 border-0 stat-card">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-4 me-3">
                        <i class="fas fa-file-invoice-dollar fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-muted fw-700 small mb-0 fs-7">DENDA BELUM BAYAR</h6>
                        <h2 class="fw-800 mb-0">Rp {{ number_format($stats['total_fines'], 0, ',', '.') }}</h2>
                    </div>
                </div>
                <div class="mt-auto">
                    <span class="text-muted small fw-700"><i class="fas fa-info-circle me-1"></i>Piutang Perpustakaan</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions Menu -->
    <div class="row g-4 mb-5">
        <div class="col-md-12">
            <div class="glass-card p-4 border-0">
                <h5 class="fw-800 text-dark mb-4 px-2">Menu Utama Administrator</h5>
                <div class="row g-3">
                    <div class="col-md-3">
                        <a href="{{ route('admin.books.index') }}" class="btn-menu shadow-sm">
                            <div class="menu-icon bg-primary"><i class="fas fa-swatches"></i></div>
                            <span class="menu-text">Kelola Koleksi Buku</span>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.members.index') }}" class="btn-menu shadow-sm">
                            <div class="menu-icon bg-success"><i class="fas fa-user-cog"></i></div>
                            <span class="menu-text">Manajemen Anggota</span>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.categories.index') }}" class="btn-menu shadow-sm">
                            <div class="menu-icon bg-warning"><i class="fas fa-shapes"></i></div>
                            <span class="menu-text">Kategori & Rak</span>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.reports.index') }}" class="btn-menu shadow-sm">
                            <div class="menu-icon bg-info"><i class="fas fa-chart-line"></i></div>
                            <span class="menu-text">Laporan Penjualan</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity Tables -->
    <div class="row g-4">
        <div class="col-md-7">
            <div class="glass-card border-0">
                <div class="card-header bg-transparent py-4 px-4 border-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-800 text-dark mb-0">Antrean Peminjaman Baru</h5>
                    <span class="badge bg-primary rounded-pill px-3">Update Real-time</span>
                </div>
                <div class="card-body px-0 pt-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">ANGGOTA</th>
                                    <th>BUKU</th>
                                    <th class="text-center">STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recent_borrowings as $borrowing)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-light rounded-circle me-3 d-flex align-items-center justify-content-center fw-800 text-primary">
                                                {{ substr($borrowing->member->user->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="fw-800 text-dark small">{{ $borrowing->member->user->name }}</div>
                                                <div class="text-muted fs-7">{{ $borrowing->member->member_code }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-600 text-dark small">{{ Str::limit($borrowing->book->title, 40) }}</div>
                                        <div class="text-muted fs-7">{{ $borrowing->borrow_date ? $borrowing->borrow_date->format('d M Y') : 'Menunggu Persetujuan' }}</div>
                                    </td>
                                    <td class="text-center">
                                        @if($borrowing->status == 'borrowed')
                                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">Pinjam</span>
                                        @elseif($borrowing->status == 'returned')
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">Kembali</span>
                                        @elseif($borrowing->status == 'pending')
                                            <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3">Pending</span>
                                        @else
                                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3">Telat</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-5">
                                        <p class="text-muted mb-0">Belum ada transaksi.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="glass-card border-0 h-100">
                <div class="card-header bg-transparent py-4 px-4 border-0">
                    <h5 class="fw-800 text-dark mb-0">Anggota Terbaru</h5>
                </div>
                <div class="card-body px-4">
                    @foreach($recent_members as $member)
                    <div class="d-flex align-items-center mb-4 pb-3 border-bottom border-light">
                        <div class="avatar bg-info bg-opacity-10 text-info rounded-4 p-3 me-3">
                            <i class="fas fa-user-circle fa-lg"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="fw-800 mb-0 text-dark">{{ $member->user->name }}</h6>
                            <p class="text-muted small mb-0">{{ $member->member_code }} • {{ $member->join_date->format('d M') }}</p>
                        </div>
                        <a href="{{ route('admin.members.show', $member) }}" class="btn btn-light btn-sm rounded-circle"><i class="fas fa-chevron-right fs-7 text-muted"></i></a>
                    </div>
                    @endforeach
                    <div class="d-grid mt-4">
                        <a href="{{ route('admin.members.index') }}" class="btn btn-light rounded-pill fw-700 py-2">Lihat Seluruh Anggota</a>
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
    .fs-7 { font-size: 0.8rem; }
    .avatar-sm { width: 40px; height: 40px; font-size: 0.9rem; }
    
    .btn-menu {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
        background: white;
        border: 1px solid rgba(0,0,0,0.05);
        border-radius: 1.25rem;
        text-decoration: none;
        transition: all 0.3s;
        height: 100%;
    }
    
    .btn-menu:hover {
        background: #f8fafc;
        transform: translateY(-5px);
        border-color: #6366f1;
    }
    
    .menu-icon {
        width: 50px;
        height: 50px;
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        margin-bottom: 1rem;
        font-size: 1.25rem;
    }
    
    .menu-text {
        font-weight: 800;
        color: #1e293b;
        font-size: 0.9rem;
        text-align: center;
    }
</style>
@endsection
