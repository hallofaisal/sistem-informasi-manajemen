@extends('layouts.app')

@section('content')
<div class="container fade-in">
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="fw-800 text-dark mb-1">Kategori & Klasifikasi Koleksi (Librarian)</h1>
                    <p class="text-muted fw-600 mb-0">Atur pengelompokan buku untuk memudahkan pencarian dan organisasi rak.</p>
                </div>
                <a href="{{ route($prefix . '.categories.create') }}" class="btn btn-premium px-4 shadow-sm">
                    <i class="fas fa-plus me-2"></i> Tambah Kategori Baru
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
            <form action="{{ route($prefix . '.categories.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-9">
                    <label class="form-label fw-800 text-muted small">CARI KATEGORI</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control bg-light border-0 shadow-none fw-600" name="search"
                               value="{{ request('search') }}" placeholder="Nama Kategori atau Kode Klasifikasi...">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1 py-2 rounded-4 fw-800 shadow-sm">Filter</button>
                        <a href="{{ route($prefix . '.categories.index') }}" class="btn btn-light py-2 rounded-4 px-3 border-0 shadow-sm"><i class="fas fa-sync-alt"></i></a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Categories Grid -->
    <div class="row g-4 mb-5">
        @forelse($categories as $category)
            <div class="col-md-4">
                <div class="glass-card border-0 h-100 shadow-sm category-card position-relative overflow-hidden">
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="bg-info bg-opacity-10 text-info p-3 rounded-4">
                                <i class="fas fa-shapes fa-2x"></i>
                            </div>
                            <span class="badge bg-light text-primary rounded-pill px-3 py-1 fw-700">{{ $category->code }}</span>
                        </div>
                        <h5 class="fw-800 text-dark mb-2">{{ $category->name }}</h5>
                        <p class="text-muted small mb-4 lh-base text-truncate-3">
                            {{ $category->description ?? 'Tidak ada deskripsi untuk kategori ini.' }}
                        </p>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-primary fw-800">
                                <span class="fs-4">{{ $category->books_count }}</span>
                                <small class="text-muted fw-600">Buku Koleksi</small>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route($prefix . '.categories.edit', $category) }}" class="btn btn-light-warning btn-sm rounded-3"><i class="fas fa-edit"></i></a>
                                <form action="{{ route($prefix . '.categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-light-danger btn-sm rounded-3"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-layer-group fa-4x text-muted opacity-25 mb-3"></i>
                <h6 class="fw-800 text-muted">Belum ada kategori buku</h6>
                <p class="text-muted small">Tambahkan kategori baru untuk mengorganisir koleksi simulasi Anda.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $categories->links() }}
    </div>
</div>

<style>
    .fw-800 { font-weight: 800; }
    .fw-700 { font-weight: 700; }
    .fw-600 { font-weight: 600; }
    .fs-7 { font-size: 0.9rem; }
    .text-truncate-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    
    .category-card { transition: all 0.3s; }
    .category-card:hover { transform: translateY(-5px); border-color: #2dd4bf !important; }
    
    .btn-light-warning { background: rgba(245, 158, 11, 0.1); color: #d97706; border: none; }
    .btn-light-danger { background: rgba(239, 68, 68, 0.1); color: #ef4444; border: none; }
    .btn-light-warning:hover { background: #f59e0b; color: white; }
    .btn-light-danger:hover { background: #ef4444; color: white; }
</style>
@endsection
