@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>Detail Buku</h2>
                <div>
                    <a href="{{ route( . '.books.edit', $book) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="{{ route( . '.books.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Book Information -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    @if($book->cover_image)
                        <img src="{{ asset('storage/' . $book->cover_image) }}"
                             alt="{{ $book->title }}" class="img-fluid rounded mb-3"
                             style="max-height: 400px; object-fit: cover;">
                    @else
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded mb-3"
                             style="height: 400px;">
                            <div class="text-center">
                                <i class="fas fa-book fa-5x mb-3"></i>
                                <p>No Cover Available</p>
                            </div>
                        </div>
                    @endif

                    <div class="d-grid gap-2">
                        <span class="badge {{ $book->is_available ? 'bg-success' : 'bg-danger' }} p-2 fs-6">
                            {{ $book->is_available ? 'Tersedia' : 'Habis' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">Statistik</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Stok:</span>
                        <strong class="badge bg-primary">{{ $book->stock }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Sedang Dipinjam:</span>
                        <strong class="badge bg-warning">
                            {{ $book->borrowings()->where('status', 'borrowed')->count() }}
                        </strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Total Peminjaman:</span>
                        <strong class="badge bg-info">{{ $book->borrowings()->count() }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Book Details -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Informasi Buku</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tbody>
                            <tr>
                                <td width="200" class="text-muted">Judul:</td>
                                <td><strong>{{ $book->title }}</strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Penulis:</td>
                                <td>{{ $book->author }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">ISBN:</td>
                                <td><code>{{ $book->isbn }}</code></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Penerbit:</td>
                                <td>{{ $book->publisher }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Tahun Terbit:</td>
                                <td>{{ $book->year }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Kategori:</td>
                                <td>
                                    <span class="badge bg-info">{{ $book->category->name }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted">Lokasi Rak:</td>
                                <td>
                                    <span class="badge bg-secondary">{{ $book->shelf->code }}</span>
                                    {{ $book->shelf->location }}
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted">Deskripsi:</td>
                                <td>{{ $book->description ?: '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Ditambahkan:</td>
                                <td>{{ $book->created_at->format('d M Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Terakhir Diupdate:</td>
                                <td>{{ $book->updated_at->format('d M Y H:i') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Borrowing History -->
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">Riwayat Peminjaman</h5>
                </div>
                <div class="card-body">
                    @if($book->borrowings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>Tanggal Pinjam</th>
                                        <th>Peminjam</th>
                                        <th>Jatuh Tempo</th>
                                        <th>Tanggal Kembali</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($book->borrowings->take(10) as $borrowing)
                                        <tr>
                                            <td>{{ $borrowing->borrow_date->format('d/m/Y') }}</td>
                                            <td>
                                                <strong>{{ $borrowing->member->user->name }}</strong><br>
                                                <small class="text-muted">{{ $borrowing->member->member_code }}</small>
                                            </td>
                                            <td>
                                                {{ $borrowing->due_date->format('d/m/Y') }}
                                                @if($borrowing->status == 'borrowed' && $borrowing->due_date < now())
                                                    <br><span class="badge bg-danger">Terlambat</span>
                                                @endif
                                            </td>
                                            <td>
                                                {{ $borrowing->return?->return_date?->format('d/m/Y') ?: '-' }}
                                            </td>
                                            <td>
                                                @if($borrowing->status == 'borrowed')
                                                    <span class="badge bg-warning">Dipinjam</span>
                                                @else
                                                    <span class="badge bg-success">Dikembalikan</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if($book->borrowings->count() > 10)
                            <p class="text-muted text-center mb-0 mt-2">
                                Menampilkan 10 dari {{ $book->borrowings->count() }} riwayat peminjaman
                            </p>
                        @endif
                    @else
                        <p class="text-muted text-center mb-0">Belum ada riwayat peminjaman.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
