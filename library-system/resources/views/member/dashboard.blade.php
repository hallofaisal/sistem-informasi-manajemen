@extends('layouts.app')

@section('content')
<div class="container fade-in">
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="glass-card bg-premium-blue p-4 text-white border-0">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-20 p-3 rounded-4 me-4">
                        <i class="fas fa-hand-sparkles fa-2x"></i>
                    </div>
                    <div>
                        <h2 class="fw-800 mb-1">Halo, {{ Auth::user()->name }}!</h2>
                        <p class="mb-0 text-white text-opacity-80 fw-600">
                            ID Anggota: <span class="badge bg-white text-primary px-3 rounded-pill">{{ $member->member_code }}</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Member Statistics -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="glass-card p-4 text-center h-100 border-0">
                <div class="bg-primary bg-opacity-10 text-primary w-60 h-60 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                    <i class="fas fa-book-open fa-2x"></i>
                </div>
                <h3 class="fw-800 mb-1 text-dark">{{ $stats['current_borrowings'] }}/{{ $stats['max_borrow'] }}</h3>
                <p class="text-muted fw-600 small mb-0">Sedang Dipinjam</p>
                <div class="progress mt-3 rounded-pill" style="height: 6px;">
                    <div class="progress-bar rounded-pill" style="width: {{ ($stats['current_borrowings']/$stats['max_borrow'])*100 }}%"></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card p-4 text-center h-100 border-0">
                <div class="bg-success bg-opacity-10 text-success w-60 h-60 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                    <i class="fas fa-check-double fa-2x"></i>
                </div>
                <h3 class="fw-800 mb-1 text-dark">{{ $stats['books_returned'] }}</h3>
                <p class="text-muted fw-600 small mb-0">Buku Selesai</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card p-4 text-center h-100 border-0">
                <div class="bg-warning bg-opacity-10 text-warning w-60 h-60 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                    <i class="fas fa-coins fa-2x"></i>
                </div>
                <h3 class="fw-800 mb-1 text-dark">Rp {{ number_format($stats['total_fines'], 0, ',', '.') }}</h3>
                <p class="text-muted fw-600 small mb-0">Total Denda</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card p-4 text-center h-100 border-0">
                <div class="{{ $member->status == 'active' ? 'bg-success' : 'bg-danger' }} bg-opacity-10 {{ $member->status == 'active' ? 'text-success' : 'text-danger' }} w-60 h-60 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                    <i class="fas {{ $member->status == 'active' ? 'fa-user-check' : 'fa-user-times' }} fa-2x"></i>
                </div>
                <h3 class="fw-800 mb-1 text-dark">{{ ucfirst($member->status) }}</h3>
                <p class="text-muted fw-600 small mb-0">Status Akun</p>
            </div>
        </div>
    </div>

    <!-- Active Borrowings & History -->
    <div class="row g-4">
        <div class="col-md-8">
            <div class="glass-card border-0 mb-4 h-100">
                <div class="card-header bg-transparent py-4 px-4 border-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-800 text-dark mb-0">Pinjaman Aktif</h5>
                    <a href="{{ route('member.books.index') }}" class="btn btn-primary btn-sm rounded-pill px-3">Cari Buku Baru</a>
                </div>
                <div class="card-body px-4 pb-4">
                    @if($active_borrowings->count() > 0)
                        @foreach($active_borrowings as $borrowing)
                        <div class="d-flex align-items-center p-3 rounded-4 mb-3 border border-light shadow-sm hover-scale transition-all">
                            <div class="flex-shrink-0 bg-primary bg-opacity-10 text-primary p-3 rounded-4 me-3">
                                <i class="fas fa-book fa-lg"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="fw-800 mb-1 text-dark">{{ $borrowing->book->title }}</h6>
                                <p class="mb-0 text-muted small">
                                    <i class="far fa-calendar-alt me-1"></i> Harus kembali: <span class="fw-700 {{ $borrowing->is_overdue ? 'text-danger' : 'text-primary' }}">{{ $borrowing->due_date->format('d M Y') }}</span>
                                </p>
                            </div>
                            <div class="ms-3">
                                @if($borrowing->is_overdue)
                                    <span class="badge bg-danger rounded-pill px-3">Terlambat {{ $borrowing->days_late }} Hari</span>
                                @else
                                    <span class="badge bg-success rounded-pill px-3">Sisa {{ Carbon\Carbon::now()->diffInDays($borrowing->due_date) }} Hari</span>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center py-5">
                            <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-state-2130362-1800926.png" style="width: 150px; opacity: 0.5;">
                            <p class="text-muted mt-3">Tidak ada peminjaman aktif.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="glass-card border-0 h-100">
                <div class="card-header bg-transparent py-4 px-4 border-0">
                    <h5 class="fw-800 text-dark mb-0">Menu Navigasi</h5>
                </div>
                <div class="card-body px-4">
                    <div class="d-grid gap-3">
                        <a href="{{ route('member.books.index') }}" class="btn btn-premium d-flex align-items-center justify-content-between">
                            <span><i class="fas fa-search me-2"></i> Cari Katalog</span>
                            <i class="fas fa-arrow-right small opacity-50"></i>
                        </a>
                        <a href="{{ route('member.profile') }}" class="btn btn-light rounded-4 p-3 d-flex align-items-center justify-content-between border-0 shadow-sm text-dark fw-700">
                            <span><i class="fas fa-user-circle text-info me-2"></i> Profil Akun</span>
                            <i class="fas fa-chevron-right small text-muted"></i>
                        </a>
                        <a href="#" class="btn btn-light rounded-4 p-3 d-flex align-items-center justify-content-between border-0 shadow-sm text-dark fw-700">
                            <span><i class="fas fa-headset text-warning me-2"></i> Bantuan</span>
                            <i class="fas fa-chevron-right small text-muted"></i>
                        </a>
                    </div>

                    @if($unpaid_fines->count() > 0)
                    <div class="mt-4 p-4 rounded-4 bg-danger bg-opacity-10 border-danger border-opacity-20">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-exclamation-circle text-danger me-2"></i>
                            <h6 class="text-danger fw-800 mb-0">Ada Tagihan denda</h6>
                        </div>
                        <p class="text-danger small mb-0">Kamu memiliki {{ $unpaid_fines->count() }} denda yang belum lunas. Segera hubungi petugas!</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .fw-800 { font-weight: 800; }
    .fw-700 { font-weight: 700; }
    .fw-600 { font-weight: 600; }
    .w-60 { width: 60px; }
    .h-60 { height: 60px; }
    .hover-scale:hover { transform: scale(1.01); }
    .transition-all { transition: all 0.2s ease; }
</style>
@endsection
