@extends('layouts.app')

@section('content')
<div class="container fade-in">
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="fw-800 text-dark mb-1">Manajemen Koleksi Buku</h1>
                    <p class="text-muted fw-600 mb-0">Kelola informasi, stok, dan ketersediaan buku di perpustakaan.</p>
                </div>
                <a href="{{ route($prefix . '.books.create') }}" class="btn btn-premium px-4 shadow-sm">
                    <i class="fas fa-plus me-2"></i> Tambah Buku Baru
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 fade show" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle me-2"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close ms-auto shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    <!-- Premium Filter Card -->
    <div class="glass-card mb-5 border-0 bg-white">
        <div class="card-body p-4">
            <form action="{{ route($prefix . '.books.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-800 text-muted small">CARI BUKU</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control bg-light border-0 shadow-none fw-600" name="search"
                               value="{{ request('search') }}" placeholder="Judul, Penulis, ISBN...">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-800 text-muted small">KATEGORI</label>
                    <select class="form-select bg-light border-0 shadow-none fw-600" name="category">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-800 text-muted small">STATUS</label>
                    <select class="form-select bg-light border-0 shadow-none fw-600" name="availability">
                        <option value="">Semua Status</option>
                        <option value="1" {{ request('availability') == '1' ? 'selected' : '' }}>Tersedia</option>
                        <option value="0" {{ request('availability') == '0' ? 'selected' : '' }}>Habis/Kosong</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex">
                    <button type="submit" class="btn btn-primary w-100 py-2 rounded-4 fw-800 me-2 shadow-sm">Filter</button>
                    <a href="{{ route($prefix . '.books.index') }}" class="btn btn-light py-2 rounded-4 px-3 border-0 shadow-sm"><i class="fas fa-sync-alt"></i></a>
                </div>
            </form>
        </div>
    </div>

    <!-- Enhanced Books Table -->
    <div class="glass-card border-0 overflow-hidden mb-5">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">INFO BUKU</th>
                        <th>ISBN & PENULIS</th>
                        <th>KATEGORI</th>
                        <th class="text-center">STOK</th>
                        <th class="text-center">STATUS</th>
                        <th class="text-center pe-4">AKSI</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse($books as $book)
                        <tr>
                            <td class="ps-4 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="me-3 position-relative">
                                        @if($book->cover_image)
                                            <img src="{{ asset('storage/' . $book->cover_image) }}" class="rounded-3 shadow-sm border" style="width: 45px; height: 60px; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded-3 d-flex align-items-center justify-content-center text-muted border" style="width: 45px; height: 60px;">
                                                <i class="fas fa-book-open small"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fw-800 text-dark small">{{ $book->title }}</div>
                                        <div class="text-muted fs-8">{{ $book->publisher }} • {{ $book->year }}</div>
                                        <div class="badge bg-light text-primary fs-8 mt-1 border-0 fw-700">Rak: {{ $book->shelf->code }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-600 text-dark small">{{ $book->author }}</div>
                                <code class="text-muted fs-8">{{ $book->isbn }}</code>
                            </td>
                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-primary border-0 rounded-pill px-3">{{ $book->category->name }}</span>
                            </td>
                            <td class="text-center">
                                <div class="fw-800 {{ $book->stock <= 2 ? 'text-danger' : 'text-dark' }}">{{ $book->stock }}</div>
                                <div class="text-muted fs-8">Unit</div>
                            </td>
                            <td class="text-center">
                                @if($book->is_available)
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1 fw-700">Tersedia</span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1 fw-700">Penuh</span>
                                @endif
                            </td>
                            <td class="text-center pe-4">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route($prefix . '.books.show', $book) }}" class="btn btn-light-primary btn-sm rounded-3"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route($prefix . '.books.edit', $book) }}" class="btn btn-light-warning btn-sm rounded-3"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route($prefix . '.books.destroy', $book) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus buku ini dari koleksi?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-light-danger btn-sm rounded-3"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fas fa-box-open fa-4x text-muted opacity-25 mb-3"></i>
                                <h6 class="fw-800 text-muted">Koleksi Buku Kosong</h6>
                                <p class="text-muted small">Coba cari dengan kata kunci lain atau tambahkan buku baru.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Premium Pagination -->
    <div class="d-flex justify-content-between align-items-center mt-4">
        <div class="text-muted fw-600 fs-7">
            Data {{ $books->firstItem() ?? 0 }} - {{ $books->lastItem() ?? 0 }} (Total: {{ $books->total() }} buku)
        </div>
        <div>
            {{ $books->links() }}
        </div>
    </div>
</div>

<style>
    .fw-800 { font-weight: 800; }
    .fw-700 { font-weight: 700; }
    .fw-600 { font-weight: 600; }
    .fs-7 { font-size: 0.9rem; }
    .fs-8 { font-size: 0.75rem; }
    
    .btn-light-primary { background: rgba(99, 102, 241, 0.1); color: #6366f1; border: none; }
    .btn-light-warning { background: rgba(245, 158, 11, 0.1); color: #d97706; border: none; }
    .btn-light-danger { background: rgba(239, 68, 68, 0.1); color: #ef4444; border: none; }
    
    .btn-light-primary:hover { background: #6366f1; color: white; }
    .btn-light-warning:hover { background: #f59e0b; color: white; }
    .btn-light-danger:hover { background: #ef4444; color: white; }
</style>
@endsection
