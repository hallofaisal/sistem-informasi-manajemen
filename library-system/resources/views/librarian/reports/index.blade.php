@extends('layouts.app')

@section('content')
<div class="container fade-in">
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="fw-800 text-dark mb-1">Laporan Perpustakaan (Librarian)</h1>
                    <p class="text-muted fw-600 mb-0">Statistik dan analisis data operasional perpustakaan secara mendetail.</p>
                </div>
                <button type="button" class="btn btn-premium px-4" onclick="window.print()">
                    <i class="fas fa-print me-2"></i> Cetak Laporan
                </button>
            </div>
        </div>
    </div>

    <!-- Date Filter Glass Card -->
    <div class="glass-card mb-5 border-0 bg-white">
        <div class="card-body p-4">
            <form action="{{ route($prefix . '.reports.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="start_date" class="form-label fw-800 text-muted small">TANGGAL MULAI</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="far fa-calendar-alt"></i></span>
                        <input type="date" class="form-control bg-light border-0 shadow-none fw-600" id="start_date" name="start_date"
                               value="{{ $startDate->format('Y-m-d') }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <label for="end_date" class="form-label fw-800 text-muted small">TANGGAL SELESAI</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="far fa-calendar-alt"></i></span>
                        <input type="date" class="form-control bg-light border-0 shadow-none fw-600" id="end_date" name="end_date"
                               value="{{ $endDate->format('Y-m-d') }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100 py-2 rounded-4 fw-800 shadow-sm">
                        <i class="fas fa-filter me-2"></i> Tampilkan Analisis
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistics Grid -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="glass-card bg-premium-blue text-white border-0 stat-card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between mb-3">
                        <div class="bg-white bg-opacity-20 p-3 rounded-4">
                            <i class="fas fa-book-reader fa-2x"></i>
                        </div>
                        <div class="text-end">
                            <i class="fas fa-arrow-up text-white opacity-50"></i>
                        </div>
                    </div>
                    <h5 class="fw-700 opacity-80 mb-1">Total Peminjaman</h5>
                    <div class="fw-800 fs-1">{{ $stats['total_borrowings'] }}</div>
                    <p class="small mb-0 text-white-50">Volume transaksi periode ini</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card bg-premium-teal text-white border-0 stat-card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between mb-3">
                        <div class="bg-white bg-opacity-20 p-3 rounded-4">
                            <i class="fas fa-undo-alt fa-2x"></i>
                        </div>
                        <div class="text-end">
                            <i class="fas fa-check text-white opacity-50"></i>
                        </div>
                    </div>
                    <h5 class="fw-700 opacity-80 mb-1">Total Pengembalian</h5>
                    <div class="fw-800 fs-1">{{ $stats['total_returns'] }}</div>
                    <p class="small mb-0 text-white-50">Buku kembali tepat waktu</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card bg-premium-rose text-white border-0 stat-card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between mb-3">
                        <div class="bg-white bg-opacity-20 p-3 rounded-4">
                            <i class="fas fa-money-bill-wave fa-2x"></i>
                        </div>
                        <div class="text-end">
                            <i class="fas fa-coins text-white opacity-50"></i>
                        </div>
                    </div>
                    <h5 class="fw-700 opacity-80 mb-1">Pendapatan Denda</h5>
                    <div class="fw-800 fs-1">Rp {{ number_format($stats['total_fines'], 0, ',', '.') }}</div>
                    <p class="small mb-0 text-white-50">Total dari denda yang terkumpul</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table Card -->
    <div class="glass-card border-0 mb-5 overflow-hidden">
        <div class="card-header bg-white py-4 px-4 border-light d-flex justify-content-between align-items-center">
            <h5 class="fw-800 text-dark mb-0">Daftar Peminjaman</h5>
            <span class="badge bg-light text-primary rounded-pill px-3 py-2 fw-700">
                Range: {{ $startDate->format('d/m/Y') }} — {{ $endDate->format('d/m/Y') }}
            </span>
        </div>
        <div class="card-body px-0 pt-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">NO</th>
                            <th>TGL PINJAM</th>
                            <th>ANGGOTA</th>
                            <th>JUDUL BUKU</th>
                            <th>BATAS TEMPO</th>
                            <th class="text-center">STATUS</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        @forelse($latest_borrowings as $borrowing)
                            <tr>
                                <td class="ps-4 fw-800 text-muted fs-7">{{ $loop->iteration }}</td>
                                <td class="fw-600 text-dark">{{ $borrowing->borrow_date ? $borrowing->borrow_date->format('d M Y') : 'N/A' }}</td>
                                <td>
                                    <div class="fw-800 text-dark small">{{ $borrowing->member->user->name }}</div>
                                    <div class="text-muted fs-8">{{ $borrowing->member->member_code }}</div>
                                </td>
                                <td>
                                    <div class="fw-600 text-dark small text-truncate" style="max-width: 300px;">{{ $borrowing->book->title }}</div>
                                    <div class="text-muted fs-8">ISBN: {{ $borrowing->book->isbn }}</div>
                                </td>
                                <td class="fw-700 text-primary">{{ $borrowing->due_date ? $borrowing->due_date->format('d/m/Y') : 'N/A' }}</td>
                                <td class="text-center">
                                    @if($borrowing->status == 'borrowed')
                                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">DIPINJAM</span>
                                    @elseif($borrowing->status == 'returned')
                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">KEMBALI</span>
                                    @else
                                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3">TERLAMBAT</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="py-4">
                                        <i class="fas fa-folder-open fa-4x text-muted opacity-25 mb-3"></i>
                                        <h6 class="fw-800 text-muted">Tidak ada data untuk periode ini</h6>
                                        <p class="text-muted small">Coba ubah rentang tanggal filter Anda.</p>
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

<style>
    .fw-800 { font-weight: 800; }
    .fw-700 { font-weight: 700; }
    .fw-600 { font-weight: 600; }
    .fs-7 { font-size: 0.9rem; }
    .fs-8 { font-size: 0.75rem; }
    
    @media print {
        .btn, .glass-card form, .navbar, .btn-premium { display: none !important; }
        .glass-card { border: 1px solid #eee !important; box-shadow: none !important; margin-bottom: 2rem !important; }
        .container { width: 100% !important; max-width: 100% !important; margin: 0 !important; padding: 0 !important; }
        body { background: white !important; }
        .badge { border: 1px solid #eee !important; color: black !important; }
    }
</style>
@endsection
