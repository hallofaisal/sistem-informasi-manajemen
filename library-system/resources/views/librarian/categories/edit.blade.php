@extends('layouts.app')

@section('content')
<div class="container fade-in">
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="fw-800 text-dark mb-1">{{ isset($category) ? 'Modifikasi Kategori (Librarian)' : 'Kategori Baru' }}</h1>
                    <p class="text-muted fw-600 mb-0">Kelola klasifikasi koleksi buku untuk mempermudah manajemen perpustakaan.</p>
                </div>
                <a href="{{ route($prefix . '.categories.index') }}" class="btn btn-light rounded-pill px-4 border-0 shadow-sm fw-700">
                    <i class="fas fa-arrow-left me-2"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="glass-card border-0 shadow-sm overflow-hidden">
                <div class="card-header bg-premium-teal text-white py-4 px-4 border-0">
                    <h5 class="fw-800 mb-0"><i class="fas fa-tags me-2"></i> {{ isset($category) ? 'Edit Data Kategori' : 'Registrasi Kategori' }}</h5>
                </div>
                <div class="card-body p-5">
                    <form action="{{ isset($category) ? route($prefix . '.categories.update', $category) : route($prefix . '.categories.store') }}" method="POST">
                        @csrf
                        @if(isset($category))
                            @method('PUT')
                        @endif

                        <div class="mb-4">
                            <label class="form-label fw-800 text-muted small">KODE KLASIFIKASI</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="fas fa-barcode"></i></span>
                                <input type="text" class="form-control bg-light border-0 shadow-none fw-800 text-primary @error('code') is-invalid @enderror" 
                                       name="code" value="{{ old('code', $category->code ?? '') }}" placeholder="Contoh: FIK-001" required>
                            </div>
                            @error('code') <div class="text-danger fs-8 fw-600 mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-800 text-muted small">NAMA KATEGORI</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="fas fa-pen-nib"></i></span>
                                <input type="text" class="form-control bg-light border-0 shadow-none fw-600 @error('name') is-invalid @enderror" 
                                       name="name" value="{{ old('name', $category->name ?? '') }}" placeholder="Contoh: Fiksi & Sastra" required>
                            </div>
                            @error('name') <div class="text-danger fs-8 fw-600 mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-5">
                            <label class="form-label fw-800 text-muted small">DESKRIPSI (OPSIONAL)</label>
                            <textarea class="form-control bg-light border-0 shadow-none fw-600 @error('description') is-invalid @enderror" 
                                      name="description" rows="4" placeholder="Jelaskan cakupan kategori ini...">{{ old('description', $category->description ?? '') }}</textarea>
                            @error('description') <div class="text-danger fs-8 fw-600 mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="reset" class="btn btn-light rounded-pill px-4 fw-800 border-0">Reset</button>
                            <button type="submit" class="btn btn-premium px-5 py-2 text-uppercase fw-800">
                                <i class="fas fa-save me-2"></i> {{ isset($category) ? 'Update Kategori' : 'Simpan Kategori' }}
                            </button>
                        </div>
                    </form>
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
    .bg-premium-teal { background: linear-gradient(135deg, #14b8a6 0%, #0d9488 100%); }
</style>
@endsection
