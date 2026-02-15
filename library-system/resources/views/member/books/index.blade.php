@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Main Content with Animation -->
    <div class="fade-in">
        <div class="row mb-5">
            <div class="col-md-12">
                <div class="d-flex justify-content-between align-items-end">
                    <div>
                        <h1 class="fw-800 text-dark mb-1">Katalog Buku</h1>
                        <p class="text-muted mb-0 fw-600">Jelajahi {{ $books->total() }} koleksi buku berkualitas di perpustakaan kami.</p>
                    </div>
                    <a href="{{ route('member.dashboard') }}" class="btn btn-light rounded-pill px-4 py-2 border-0 shadow-sm fw-700">
                        <i class="fas fa-arrow-left me-2"></i> Dashboard
                    </a>
                </div>
            </div>
        </div>

        <!-- Enhanced Search Bar -->
        <div class="row mb-5">
            <div class="col-md-12">
                <div class="glass-card p-2 border-0 shadow-sm rounded-pill overflow-hidden bg-white">
                    <form action="{{ route('member.books.index') }}" method="GET" class="d-flex align-items-center">
                        <div class="flex-grow-1 position-relative d-flex align-items-center">
                            <i class="fas fa-search text-primary ms-3 opacity-50"></i>
                            <input type="text" class="form-control border-0 bg-transparent py-3 ps-3 shadow-none fw-600" 
                                   name="search" value="{{ request('search') }}" 
                                   placeholder="Cari berdasarkan judul, penulis, ISBN, atau topik menarik lainnya...">
                        </div>
                        <button type="submit" class="btn btn-premium rounded-pill px-5 py-2 me-1">
                            Cari Buku
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Featured Categories/Filters (Mockup) -->
        <div class="row mb-4">
            <div class="col-md-12 d-flex gap-2 overflow-auto pb-2 scrollbar-none">
                <a href="{{ route('member.books.index') }}" class="btn {{ !request('search') ? 'btn-primary' : 'btn-light' }} rounded-pill px-4 fw-700 shadow-sm border-0">Semua</a>
                @foreach(['Teknologi', 'Sains', 'Novel', 'Sejarah', 'Bisnis'] as $cat)
                    <button class="btn btn-light rounded-pill px-4 fw-700 shadow-sm border-0 whitespace-nowrap">{{ $cat }}</button>
                @endforeach
            </div>
        </div>

        <!-- Books Grid -->
        <div class="row g-4">
            @forelse($books as $book)
                <div class="col-md-3 col-sm-6">
                    <div class="glass-card h-100 border-0 overflow-hidden book-premium-card">
                        <div class="position-relative book-cover-wrapper">
                            @if($book->cover_image)
                                <img src="{{ asset('storage/' . $book->cover_image) }}" class="img-fluid w-100" 
                                     alt="{{ $book->title }}" style="height: 320px; object-fit: cover;">
                            @else
                                <div class="bg-premium-blue text-white d-flex flex-column align-items-center justify-content-center" 
                                     style="height: 320px;">
                                    <i class="fas fa-book-open fa-4x mb-3 opacity-50"></i>
                                    <span class="fw-800 opacity-75">NO COVER</span>
                                </div>
                            @endif
                            
                            <div class="overlay-info">
                                <button class="btn btn-white btn-sm rounded-pill fw-800 py-2 border-0 shadow" 
                                        data-bs-toggle="modal" data-bs-target="#bookModal{{ $book->id }}">
                                    <i class="fas fa-eye me-2"></i> Lihat Detail
                                </button>
                            </div>

                            <div class="position-absolute top-0 end-0 p-3">
                                <span class="badge {{ $book->available > 0 ? 'bg-success' : 'bg-danger' }} rounded-pill shadow-sm px-3">
                                    {{ $book->available > 0 ? 'Tersedia' : 'Dipinjam' }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="card-body p-4">
                            <small class="text-primary fw-800 text-uppercase ls-1 fs-7 mb-2 d-block">{{ $book->category->name }}</small>
                            <h5 class="fw-800 text-dark text-truncate-2 mb-2 h-50px" title="{{ $book->title }}">{{ $book->title }}</h5>
                            <p class="text-muted small mb-3"><i class="fas fa-pencil-alt me-2 text-primary"></i>{{ $book->author }}</p>
                            
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <div class="small fw-700 text-dark">
                                    <i class="fas fa-layer-group text-muted me-1"></i> {{ $book->shelf->code }}
                                </div>
                                <div class="text-primary fw-800">
                                    <span class="fs-4">{{ $book->available }}</span><small class="text-muted">/{{ $book->stock }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="glass-card p-5 border-0 bg-white shadow-none">
                        <img src="https://cdni.iconscout.com/illustration/premium/thumb/file-not-found-2130361-1800925.png" style="width: 250px;">
                        <h3 class="fw-800 mt-4">Koleksi Tidak Ditemukan</h3>
                        <p class="text-muted fw-600">Ups! Maaf, kami tidak dapat menemukan buku dengan kata kunci tersebut.</p>
                        <a href="{{ route('member.books.index') }}" class="btn btn-premium px-5 py-3 mt-3">Tampilkan Semua Koleksi</a>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Enhanced Pagination -->
        <div class="mt-5 d-flex justify-content-center">
            {{ $books->links() }}
        </div>
    </div>

    <!-- Modals (Placed outside any transformation for better z-index handling) -->
    @foreach($books as $book)
        <div class="modal fade" id="bookModal{{ $book->id }}" tabindex="-1" aria-hidden="true" style="z-index: 9999;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content glass-card border-0 overflow-hidden shadow-lg" style="transform: none !important;">
                    <div class="modal-header border-0 pb-0 shadow-none bg-transparent">
                        <button type="button" class="btn-close shadow-none p-3" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-5 pt-0">
                        <div class="row align-items-start">
                            <div class="col-md-5">
                                @if($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" class="img-fluid rounded-4 shadow-lg mb-4" alt="{{ $book->title }}">
                                @else
                                    <div class="bg-premium-blue rounded-4 d-flex align-items-center justify-content-center py-5 shadow-lg mb-4" style="height: 400px;">
                                        <i class="fas fa-book-open fa-6x text-white opacity-50"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-7 ps-md-4">
                                <span class="badge bg-primary bg-opacity-10 text-primary mb-2 px-3 rounded-pill">{{ $book->category->name }}</span>
                                <h2 class="fw-800 text-dark mb-1">{{ $book->title }}</h2>
                                <h5 class="text-primary fw-600 mb-4">{{ $book->author }}</h5>
                                
                                <div class="glass-card bg-light p-4 mb-4 border-0 rounded-4 shadow-none">
                                    <div class="row g-3">
                                        <div class="col-6">
                                            <label class="text-muted small d-block mb-1 fw-700">ISBN</label>
                                            <span class="fw-800 text-dark">{{ $book->isbn }}</span>
                                        </div>
                                        <div class="col-6">
                                            <label class="text-muted small d-block mb-1 fw-700">TERBIT</label>
                                            <span class="fw-800 text-dark">{{ $book->year }}</span>
                                        </div>
                                        <div class="col-6">
                                            <label class="text-muted small d-block mb-1 fw-700">PENERBIT</label>
                                            <span class="fw-800 text-dark">{{ $book->publisher }}</span>
                                        </div>
                                        <div class="col-6">
                                            <label class="text-muted small d-block mb-1 fw-700">LOKASI RAK</label>
                                            <span class="fw-800 text-primary">{{ $book->shelf->code }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <h6 class="fw-800 text-dark mb-2">Sinopsis / Ringkasan:</h6>
                                    <p class="text-muted small lh-lg">{{ $book->description ?? 'Deskripsi untuk buku ini belum tersedia di dalam sistem informasi perpustakaan.' }}</p>
                                </div>
                                
                                <div class="d-flex align-items-center justify-content-between p-3 bg-primary bg-opacity-10 rounded-4">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-info-circle text-primary me-3 fa-lg"></i>
                                        <div>
                                            <p class="mb-0 fw-800 text-primary">Stok Tersedia: {{ $book->available }} Buku</p>
                                            <small class="text-muted">Dari total {{ $book->stock }} koleksi</small>
                                        </div>
                                    </div>
                                    @if($book->available > 0)
                                        <form action="{{ route('member.books.borrow', $book) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-800 shadow-sm">
                                                Pinjam Sekarang
                                            </button>
                                        </form>
                                    @else
                                        <button class="btn btn-secondary rounded-pill px-4 fw-800 shadow-sm" disabled>
                                            Stok Kosong
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<style>
    .fw-800 { font-weight: 800; }
    .fw-700 { font-weight: 700; }
    .fw-600 { font-weight: 600; }
    .ls-1 { letter-spacing: 0.1em; }
    .fs-7 { font-size: 0.7rem; }
    .h-50px { height: 50px; overflow: hidden; }
    .text-truncate-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    
    .scrollbar-none::-webkit-scrollbar { display: none; }
    .scrollbar-none { -ms-overflow-style: none; scrollbar-width: none; }
    
    .book-premium-card {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    
    .book-premium-card:hover {
        transform: translateY(-10px) scale(1.02);
    }
    
    .book-cover-wrapper {
        overflow: hidden;
    }
    
    .overlay-info {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(99, 102, 241, 0.4);
        backdrop-filter: blur(5px);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: all 0.3s;
    }
    
    .book-premium-card:hover .overlay-info {
        opacity: 1;
    }
    
    .btn-white {
        background: white;
        color: #6366f1;
    }
</style>
@endsection
