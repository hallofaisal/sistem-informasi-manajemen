@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h4 class="mb-0">Belum Terdaftar sebagai Anggota</h4>
                </div>

                <div class="card-body text-center">
                    <div class="alert alert-warning">
                        <h5><i class="fas fa-exclamation-circle"></i> Perhatian!</h5>
                        <p>Anda belum terdaftar sebagai anggota perpustakaan.</p>
                    </div>

                    <p class="mb-4">
                        Untuk dapat meminjam buku di perpustakaan, Anda harus terdaftar sebagai anggota terlebih dahulu.
                        Silakan hubungi petugas perpustakaan untuk mendaftar.
                    </p>

                    <div class="card mb-4">
                        <div class="card-body">
                            <h5>Persyaratan Pendaftaran:</h5>
                            <ul class="text-left">
                                <li>Fotokopi KTP/Kartu Pelajar</li>
                                <li>Pas Foto 3x4 (2 lembar)</li>
                                <li>Mengisi formulir pendaftaran</li>
                            </ul>
                        </div>
                    </div>

                    <a href="#" class="btn btn-primary">Hubungi Petugas</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
