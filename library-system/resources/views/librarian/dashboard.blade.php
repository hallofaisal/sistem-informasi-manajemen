@extends('layouts.app')

@section('content')
<div class="container fade-in">
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="glass-card bg-premium-teal p-5 text-white border-0 overflow-hidden position-relative">
                <div class="position-absolute top-0 end-0 p-5 opacity-10">
                    <i class="fas fa-user-tie fa-10x"></i>
                </div>
                <div class="position-relative z-index-10">
                    <h1 class="fw-800 mb-2">Panel Petugas Perpustakaan</h1>
                    <p class="mb-0 text-white text-opacity-80 fs-5 fw-600">
                        Selamat bertugas, <span class="text-warning fw-800">{{ Auth::user()->name }}</span>. 
                        Siap melayani pengunjung hari ini?
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Librarian Statistics Grid -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="glass-card p-4 h-100 border-0 stat-card">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-4 me-3">
                        <i class="fas fa-book-reader fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-muted fw-700 small mb-0 fs-7 text-uppercase">Buku Dipinjam</h6>
                        <h2 class="fw-800 mb-0">{{ $stats['active_borrowings'] }}</h2>
                    </div>
                </div>
                <div class="mt-auto">
                    <span class="text-primary small fw-700">Total Transaksi Aktif</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card p-4 h-100 border-0 stat-card">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-4 me-3">
                        <i class="fas fa-history fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-muted fw-700 small mb-0 fs-7 text-uppercase">Terlambat</h6>
                        <h2 class="fw-800 mb-0">{{ $stats['overdue_borrowings'] }}</h2>
                    </div>
                </div>
                <div class="mt-auto">
                    <span class="text-danger small fw-700">Butuh Tindak Lanjut</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card p-4 h-100 border-0 stat-card">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-success bg-opacity-10 text-success p-3 rounded-4 me-3">
                        <i class="fas fa-calendar-check fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-muted fw-700 small mb-0 fs-7 text-uppercase">Pinjaman Baru</h6>
                        <h2 class="fw-800 mb-0">{{ $stats['new_borrowings_today'] }}</h2>
                    </div>
                </div>
                <div class="mt-auto">
                    <span class="text-success small fw-700">Transaksi Hari Ini</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card p-4 h-100 border-0 stat-card">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-4 me-3">
                        <i class="fas fa-undo fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-muted fw-700 small mb-0 fs-7 text-uppercase">Kembali Hari Ini</h6>
                        <h2 class="fw-800 mb-0">{{ $stats['returns_today'] }}</h2>
                    </div>
                </div>
                <div class="mt-auto">
                    <span class="text-warning small fw-700">Buku Masuk Kembali</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Librarian Quick Actions -->
    <div class="row g-4 mb-5">
        <div class="col-md-12">
            <div class="glass-card p-4 border-0">
                <h5 class="fw-800 text-dark mb-4">Layanan Perpustakaan</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <a href="{{ route('librarian.books.index') }}" class="btn-menu-horizontal shadow-sm p-3">
                            <div class="icon-box bg-primary me-3"><i class="fas fa-book-medical"></i></div>
                            <div class="text-start">
                                <h6 class="fw-800 mb-1 text-dark small">Koleksi Buku</h6>
                                <p class="text-muted fs-8 mb-0">Kelola stok buku</p>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('librarian.categories.index') }}" class="btn-menu-horizontal shadow-sm p-3">
                            <div class="icon-box bg-info me-3"><i class="fas fa-tags"></i></div>
                            <div class="text-start">
                                <h6 class="fw-800 mb-1 text-dark small">Kategori Buku</h6>
                                <p class="text-muted fs-8 mb-0">Atur klasifikasi</p>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('librarian.members.index') }}" class="btn-menu-horizontal shadow-sm p-3">
                            <div class="icon-box bg-success me-3"><i class="fas fa-address-book"></i></div>
                            <div class="text-start">
                                <h6 class="fw-800 mb-1 text-dark small">Anggota</h6>
                                <p class="text-muted fs-8 mb-0">Data member</p>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="{{ route('librarian.borrowings.index') }}" class="btn-menu-horizontal shadow-sm p-3">
                            <div class="icon-box bg-purple-accent me-3"><i class="fas fa-hand-holding-heart"></i></div>
                            <div class="text-start">
                                <h2 class="fw-800 mb-1 text-dark fs-6">Sirkulasi & Peminjaman</h2>
                                <p class="text-muted small mb-0">Konfirmasi request pinjam dari anggota</p>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="{{ route('librarian.reports.index') }}" class="btn-menu-horizontal shadow-sm p-3">
                            <div class="icon-box bg-warning me-3"><i class="fas fa-file-invoice"></i></div>
                            <div class="text-start">
                                <h2 class="fw-800 mb-1 text-dark fs-6">Laporan Koleksi</h2>
                                <p class="text-muted small mb-0">Analisis data sirkulasi lengkap</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="row g-4">
        <div class="col-md-12">
            <div class="glass-card border-0">
                <div class="card-header bg-transparent py-4 px-4 border-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-800 text-dark mb-0">Aktivitas Peminjaman Terbaru</h5>
                    <button class="btn btn-light rounded-pill btn-sm fw-700 px-3">Lihat Semua</button>
                </div>
                <div class="card-body px-0 pt-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">PETUGAS</th>
                                    <th>ANNGOTA</th>
                                    <th>BUKU</th>
                                    <th>TANGGAL</th>
                                    <th class="text-center">STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recent_borrowings as $borrowing)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-700 text-dark small text-uppercase">{{ $borrowing->librarian->name ?? 'System' }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-800 text-dark small">{{ $borrowing->member->user->name }}</div>
                                        <div class="text-muted fs-8">{{ $borrowing->member->member_code }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-600 text-dark small text-truncate" style="max-width: 200px;">{{ $borrowing->book->title }}</div>
                                    </td>
                                    <td>
                                        @if($borrowing->borrow_date)
                                            <div class="small fw-700 text-primary">{{ $borrowing->borrow_date->format('d M Y') }}</div>
                                            <div class="text-muted fs-8">Tempo: {{ $borrowing->due_date->format('d/m/Y') }}</div>
                                        @else
                                            <div class="small fw-700 text-warning">Menunggu</div>
                                            <div class="text-muted fs-8">Belum disetujui</div>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($borrowing->status == 'borrowed')
                                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">PINJAM</span>
                                        @elseif($borrowing->status == 'returned')
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">KEMBALI</span>
                                        @elseif($borrowing->status == 'pending')
                                            <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3">PENDING</span>
                                        @else
                                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3">OVERDUE</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <p class="text-muted mb-0">Belum ada transaksi terekam.</p>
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
    .fs-7 { font-size: 0.8rem; }
    .fs-8 { font-size: 0.75rem; }
    
    .btn-menu-horizontal {
        display: flex;
        align-items: center;
        background: white;
        border: 1px solid rgba(0,0,0,0.05);
        border-radius: 1.25rem;
        text-decoration: none;
        transition: all 0.3s;
        width: 100%;
    }
    
    .btn-menu-horizontal:hover {
        background: #f8fafc;
        transform: translateX(5px);
        border-color: #2dd4bf;
    }
    
    .icon-box {
        width: 50px;
        height: 50px;
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.25rem;
        flex-shrink: 0;
    }
</style>
@endsection
