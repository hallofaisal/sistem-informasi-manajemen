@extends('layouts.app')

@section('content')
<div class="container fade-in">
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="fw-800 text-dark mb-1">Manajemen Anggota (Librarian)</h1>
                    <p class="text-muted fw-600 mb-0">Kelola data keanggotaan, status, dan riwayat peminjaman member.</p>
                </div>
                <a href="{{ route($prefix . '.members.create') }}" class="btn btn-premium px-4 shadow-sm">
                    <i class="fas fa-plus me-2"></i> Tambah Anggota Baru
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 fade show" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle me-3 fa-lg"></i>
                <div class="fw-600">{{ session('success') }}</div>
                <button type="button" class="btn-close ms-auto shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-4 fade show" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-circle me-3 fa-lg"></i>
                <div class="fw-600">{{ session('error') }}</div>
                <button type="button" class="btn-close ms-auto shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    <!-- Search Card -->
    <div class="glass-card mb-5 border-0 bg-white shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route($prefix . '.members.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-9">
                    <label class="form-label fw-800 text-muted small">CARI ANGGOTA</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control bg-light border-0 shadow-none fw-600" name="search"
                               value="{{ request('search') }}" placeholder="Nama, Email, Kode Anggota, student ID...">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1 py-2 rounded-4 fw-800 shadow-sm">Filter</button>
                        <a href="{{ route($prefix . '.members.index') }}" class="btn btn-light py-2 rounded-4 px-3 border-0 shadow-sm"><i class="fas fa-sync-alt"></i></a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Members Table -->
    <div class="glass-card border-0 overflow-hidden shadow-sm mb-5">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">PROFIL ANGGOTA</th>
                        <th>INFO IDENTITAS</th>
                        <th class="text-center">STATUS</th>
                        <th class="text-center">AKTIVITAS</th>
                        <th class="text-center pe-4">AKSI</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse($members as $member)
                        <tr>
                            <td class="ps-4 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-info bg-opacity-10 text-info rounded-circle me-3 d-flex align-items-center justify-content-center fw-800">
                                        {{ substr($member->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="fw-800 text-dark small">{{ $member->user->name }}</div>
                                        <div class="text-muted fs-8">{{ $member->user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-600 text-dark small"><i class="fas fa-hashtag me-2 text-muted"></i>{{ $member->member_code }}</div>
                                <div class="text-muted fs-8"><i class="fas fa-id-card me-2 text-muted"></i>ID: {{ $member->student_id ?? '-' }}</div>
                            </td>
                            <td class="text-center">
                                @if($member->status == 'active')
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1 fw-700">Aktif</span>
                                @elseif($member->status == 'inactive')
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-1 fw-700">Nonaktif</span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1 fw-700">Suspended</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="fw-800 text-primary">{{ $member->current_borrow }}</div>
                                <div class="text-muted fs-8">Buku Dipinjam</div>
                            </td>
                            <td class="text-center pe-4">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route($prefix . '.members.show', $member) }}" class="btn btn-light-primary btn-sm rounded-3"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route($prefix . '.members.edit', $member) }}" class="btn btn-light-warning btn-sm rounded-3"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route($prefix . '.members.destroy', $member) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data anggota ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-light-danger btn-sm rounded-3"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="fas fa-users-slash fa-4x text-muted opacity-25 mb-3"></i>
                                <h6 class="fw-800 text-muted">Belum ada anggota terdaftar</h6>
                                <p class="text-muted small">Mulai dengan menambahkan anggota baru ke sistem.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-between align-items-center mt-4">
        <div class="text-muted fw-600 fs-7">
            Data {{ $members->firstItem() ?? 0 }} - {{ $members->lastItem() ?? 0 }} (Total: {{ $members->total() }} anggota)
        </div>
        <div>
            {{ $members->links() }}
        </div>
    </div>
</div>

<style>
    .fw-800 { font-weight: 800; }
    .fw-700 { font-weight: 700; }
    .fw-600 { font-weight: 600; }
    .fs-7 { font-size: 0.9rem; }
    .fs-8 { font-size: 0.75rem; }
    .avatar-sm { width: 38px; height: 38px; }
    
    .btn-light-primary { background: rgba(99, 102, 241, 0.1); color: #6366f1; border: none; }
    .btn-light-warning { background: rgba(245, 158, 11, 0.1); color: #d97706; border: none; }
    .btn-light-danger { background: rgba(239, 68, 68, 0.1); color: #ef4444; border: none; }
    
    .btn-light-primary:hover { background: #6366f1; color: white; }
    .btn-light-warning:hover { background: #f59e0b; color: white; }
    .btn-light-danger:hover { background: #ef4444; color: white; }
</style>
@endsection
