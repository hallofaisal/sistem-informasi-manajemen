# Sistem Informasi Manajemen Perpustakaan - Part 4
## Seeders, Factories, Views, dan API

---

## Seeders dan Factories

### 1. Database Seeder

File: `database/seeders/DatabaseSeeder.php`

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            SettingSeeder::class,
            CategorySeeder::class,
            ShelfSeeder::class,
            BookSeeder::class,
            MemberSeeder::class,
            // BorrowingSeeder::class, // Optional for testing
        ]);
    }
}
```

### 2. User Seeder

File: `database/seeders/UserSeeder.php`

```php
<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@library.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890',
            'address' => 'Jl. Admin No. 1',
            'is_active' => true,
        ]);

        // Librarian
        User::create([
            'name' => 'Petugas Perpustakaan',
            'email' => 'librarian@library.com',
            'password' => Hash::make('password'),
            'role' => 'librarian',
            'phone' => '081234567891',
            'address' => 'Jl. Petugas No. 2',
            'is_active' => true,
        ]);

        // Member
        User::create([
            'name' => 'Member Test',
            'email' => 'member@library.com',
            'password' => Hash::make('password'),
            'role' => 'member',
            'phone' => '081234567892',
            'address' => 'Jl. Member No. 3',
            'is_active' => true,
        ]);

        // Create additional librarians
        User::factory()
            ->count(2)
            ->create(['role' => 'librarian']);

        // Create additional members
        User::factory()
            ->count(10)
            ->create(['role' => 'member']);
    }
}
```

### 3. Setting Seeder

File: `database/seeders/SettingSeeder.php`

```php
<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General Settings
            [
                'key' => 'library.name',
                'value' => 'Perpustakaan Digital',
                'type' => 'string',
                'description' => 'Nama Perpustakaan',
            ],
            [
                'key' => 'library.address',
                'value' => 'Jl. Pendidikan No. 123',
                'type' => 'string',
                'description' => 'Alamat Perpustakaan',
            ],
            [
                'key' => 'library.phone',
                'value' => '021-12345678',
                'type' => 'string',
                'description' => 'Nomor Telepon',
            ],
            [
                'key' => 'library.email',
                'value' => 'info@library.com',
                'type' => 'string',
                'description' => 'Email Perpustakaan',
            ],

            // Borrowing Settings
            [
                'key' => 'borrowing.max_days',
                'value' => '7',
                'type' => 'integer',
                'description' => 'Maksimal hari peminjaman',
            ],
            [
                'key' => 'borrowing.max_books',
                'value' => '3',
                'type' => 'integer',
                'description' => 'Maksimal buku yang dapat dipinjam',
            ],
            [
                'key' => 'borrowing.fine_per_day',
                'value' => '1000',
                'type' => 'integer',
                'description' => 'Denda per hari keterlambatan (Rp)',
            ],

            // Member Settings
            [
                'key' => 'member.membership_duration',
                'value' => '365',
                'type' => 'integer',
                'description' => 'Durasi keanggotaan (hari)',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}
```

### 4. Category Seeder

File: `database/seeders/CategorySeeder.php`

```php
<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Fiksi', 'code' => 'FIK', 'description' => 'Buku cerita fiksi'],
            ['name' => 'Non-Fiksi', 'code' => 'NFK', 'description' => 'Buku non-fiksi'],
            ['name' => 'Komputer', 'code' => 'KOM', 'description' => 'Buku teknologi dan komputer'],
            ['name' => 'Sains', 'code' => 'SCI', 'description' => 'Buku sains dan teknologi'],
            ['name' => 'Sejarah', 'code' => 'SEJ', 'description' => 'Buku sejarah'],
            ['name' => 'Biografi', 'code' => 'BIO', 'description' => 'Buku biografi'],
            ['name' => 'Anak-anak', 'code' => 'ANK', 'description' => 'Buku untuk anak-anak'],
            ['name' => 'Referensi', 'code' => 'REF', 'description' => 'Buku referensi'],
            ['name' => 'Agama', 'code' => 'AGM', 'description' => 'Buku agama'],
            ['name' => 'Bahasa', 'code' => 'BHS', 'description' => 'Buku pembelajaran bahasa'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
```

### 5. Shelf Seeder

File: `database/seeders/ShelfSeeder.php`

```php
<?php

namespace Database\Seeders;

use App\Models\Shelf;
use Illuminate\Database\Seeder;

class ShelfSeeder extends Seeder
{
    public function run(): void
    {
        $shelves = [
            ['name' => 'Rak A1', 'code' => 'A1', 'location' => 'Lantai 1 - Kiri', 'capacity' => 100],
            ['name' => 'Rak A2', 'code' => 'A2', 'location' => 'Lantai 1 - Kanan', 'capacity' => 100],
            ['name' => 'Rak B1', 'code' => 'B1', 'location' => 'Lantai 2 - Kiri', 'capacity' => 150],
            ['name' => 'Rak B2', 'code' => 'B2', 'location' => 'Lantai 2 - Tengah', 'capacity' => 150],
            ['name' => 'Rak B3', 'code' => 'B3', 'location' => 'Lantai 2 - Kanan', 'capacity' => 150],
            ['name' => 'Rak C1', 'code' => 'C1', 'location' => 'Lantai 3 - Referensi', 'capacity' => 200],
        ];

        foreach ($shelves as $shelf) {
            Shelf::create($shelf);
        }
    }
}
```

### 6. User Factory

File: `database/factories/UserFactory.php`

```php
<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected static ?string $password = null;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'member',
            'phone' => fake()->phoneNumber(),
            'address' => fake()->address(),
            'is_active' => true,
            'remember_token' => Str::random(10),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin',
        ]);
    }

    public function librarian(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'librarian',
        ]);
    }

    public function member(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'member',
        ]);
    }
}
```

### 7. Book Factory

File: `database/factories/BookFactory.php`

```php
<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Shelf;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    public function definition(): array
    {
        $stock = fake()->numberBetween(1, 10);

        return [
            'isbn' => fake()->isbn13(),
            'title' => fake()->sentence(4),
            'author' => fake()->name(),
            'publisher' => fake()->company(),
            'year' => fake()->year(),
            'pages' => fake()->numberBetween(100, 500),
            'language' => fake()->randomElement(['Indonesia', 'English']),
            'description' => fake()->paragraph(),
            'barcode' => 'BK' . time() . fake()->unique()->numberBetween(1000, 9999),
            'category_id' => Category::inRandomOrder()->first()->id,
            'shelf_id' => Shelf::inRandomOrder()->first()->id,
            'stock' => $stock,
            'available' => $stock,
            'is_available' => true,
        ];
    }
}
```

---

## Views dengan AdminLTE

### 1. Master Layout

File: `resources/views/layouts/app.blade.php`

```blade
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - @yield('title')</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.5/dist/sweetalert2.min.css">

    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Navbar -->
    @include('layouts.navbar')

    <!-- Main Sidebar Container -->
    @include('layouts.sidebar')

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <!-- Content Header -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">@yield('page-title')</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            @yield('breadcrumb')
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </section>
    </div>

    <!-- Footer -->
    @include('layouts.footer')
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap 4 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.5/dist/sweetalert2.all.min.js"></script>

<script>
    // DataTable initialization
    $(document).ready(function() {
        $('.datatable').DataTable({
            "responsive": true,
            "autoWidth": false,
        });
    });

    // Delete confirmation
    function confirmDelete(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>

@stack('scripts')
</body>
</html>
```

### 2. Sidebar

File: `resources/views/layouts/sidebar.blade.php`

```blade
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ route('dashboard') }}" class="brand-link">
        <img src="{{ asset('img/library-logo.png') }}" alt="Library Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">Library System</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ auth()->user()->photo ? asset('storage/photos/'.auth()->user()->photo) : asset('img/default-avatar.png') }}" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">{{ auth()->user()->name }}</a>
                <small class="badge badge-info">{{ ucfirst(auth()->user()->role) }}</small>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                @if(auth()->user()->isAdmin() || auth()->user()->isLibrarian())
                    <!-- Books Management -->
                    <li class="nav-item {{ request()->is('books*') || request()->is('categories*') || request()->is('shelves*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-book"></i>
                            <p>
                                Manajemen Buku
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('books.index') }}" class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Daftar Buku</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Kategori Buku</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('shelves.index') }}" class="nav-link {{ request()->routeIs('shelves.*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Rak Buku</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Members -->
                    <li class="nav-item">
                        <a href="{{ route('members.index') }}" class="nav-link {{ request()->routeIs('members.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Anggota</p>
                        </a>
                    </li>

                    <!-- Transactions -->
                    <li class="nav-item {{ request()->is('borrowings*') || request()->is('returns*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-exchange-alt"></i>
                            <p>
                                Transaksi
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('borrowings.index') }}" class="nav-link {{ request()->routeIs('borrowings.*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Peminjaman</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('returns.index') }}" class="nav-link {{ request()->routeIs('returns.*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Pengembalian</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('borrowings.overdue') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Buku Terlambat</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Fines -->
                    <li class="nav-item">
                        <a href="{{ route('fines.index') }}" class="nav-link {{ request()->routeIs('fines.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-money-bill-wave"></i>
                            <p>Denda</p>
                        </a>
                    </li>

                    <!-- Reports -->
                    <li class="nav-item {{ request()->is('reports*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-chart-bar"></i>
                            <p>
                                Laporan
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('reports.borrowed-books') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Buku Dipinjam</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('reports.overdue-books') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Buku Terlambat</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('reports.fines') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Laporan Denda</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('reports.members') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Laporan Anggota</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('reports.book-stock') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Stok Buku</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                @if(auth()->user()->isAdmin())
                    <!-- User Management -->
                    <li class="nav-item">
                        <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user-shield"></i>
                            <p>Manajemen User</p>
                        </a>
                    </li>

                    <!-- Settings -->
                    <li class="nav-item">
                        <a href="{{ route('settings.index') }}" class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-cog"></i>
                            <p>Pengaturan</p>
                        </a>
                    </li>
                @endif

                @if(auth()->user()->isMember())
                    <!-- Catalog -->
                    <li class="nav-item">
                        <a href="{{ route('catalog') }}" class="nav-link {{ request()->routeIs('catalog') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-book-open"></i>
                            <p>Katalog Buku</p>
                        </a>
                    </li>

                    <!-- My Borrowings -->
                    <li class="nav-item">
                        <a href="{{ route('my-borrowings') }}" class="nav-link {{ request()->routeIs('my-borrowings') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-history"></i>
                            <p>Riwayat Pinjaman</p>
                        </a>
                    </li>
                @endif

                <!-- Logout -->
                <li class="nav-item">
                    <a href="{{ route('logout') }}" class="nav-link"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Logout</p>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>
        </nav>
    </div>
</aside>
```

### 3. Contoh View - Books Index

File: `resources/views/books/index.blade.php`

```blade
@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('page-title', 'Daftar Buku')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
    <li class="breadcrumb-item active">Buku</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Buku Perpustakaan</h3>
                <div class="card-tools">
                    <a href="{{ route('books.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Tambah Buku
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Filter -->
                <form action="{{ route('books.index') }}" method="GET" class="mb-3">
                    <div class="row">
                        <div class="col-md-3">
                            <input type="text" name="search" class="form-control" placeholder="Cari buku..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3">
                            <select name="category_id" class="form-control">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="shelf_id" class="form-control">
                                <option value="">Semua Rak</option>
                                @foreach($shelves as $shelf)
                                    <option value="{{ $shelf->id }}" {{ request('shelf_id') == $shelf->id ? 'selected' : '' }}>
                                        {{ $shelf->name }} - {{ $shelf->location }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-info">
                                <i class="fas fa-search"></i> Filter
                            </button>
                            <a href="{{ route('books.index') }}" class="btn btn-secondary">Reset</a>
                        </div>
                    </div>
                </form>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Cover</th>
                                <th>Judul</th>
                                <th>Pengarang</th>
                                <th>Kategori</th>
                                <th>Rak</th>
                                <th>Stok</th>
                                <th>Tersedia</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($books as $book)
                                <tr>
                                    <td>
                                        <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" style="width: 50px; height: 70px; object-fit: cover;">
                                    </td>
                                    <td>
                                        <strong>{{ $book->title }}</strong><br>
                                        <small>ISBN: {{ $book->isbn }}</small>
                                    </td>
                                    <td>{{ $book->author }}</td>
                                    <td>{{ $book->category->name }}</td>
                                    <td>{{ $book->shelf->name }}</td>
                                    <td>{{ $book->stock }}</td>
                                    <td>{{ $book->available }}</td>
                                    <td>
                                        @if($book->is_available)
                                            <span class="badge badge-success">Tersedia</span>
                                        @else
                                            <span class="badge badge-danger">Dipinjam Semua</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('books.show', $book) }}" class="btn btn-info btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('books.edit', $book) }}" class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('books.qrcode', $book) }}" class="btn btn-secondary btn-sm">
                                                <i class="fas fa-qrcode"></i>
                                            </a>
                                            <form action="{{ route('books.destroy', $book) }}" method="POST" id="delete-form-{{ $book->id }}" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete({{ $book->id }})">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center">Tidak ada data buku</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-3">
                    {{ $books->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
```

---

## API Endpoints

File: `routes/api.php`

```php
<?php

use App\Http\Controllers\Api\BookApiController;
use App\Http\Controllers\Api\MemberApiController;
use App\Http\Controllers\Api\BorrowingApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Public API endpoints
Route::prefix('v1')->group(function () {

    // Books API
    Route::get('/books', [BookApiController::class, 'index']);
    Route::get('/books/search', [BookApiController::class, 'search']);
    Route::get('/books/{book}', [BookApiController::class, 'show']);
    Route::get('/books/category/{category}', [BookApiController::class, 'byCategory']);
    Route::get('/books/barcode/{barcode}', [BookApiController::class, 'byBarcode']);

    // Categories API
    Route::get('/categories', [BookApiController::class, 'categories']);

    // Protected API (requires authentication)
    Route::middleware('auth:sanctum')->group(function () {

        // Member API
        Route::get('/members', [MemberApiController::class, 'index']);
        Route::get('/members/{member}', [MemberApiController::class, 'show']);

        // Borrowing API
        Route::get('/borrowings', [BorrowingApiController::class, 'index']);
        Route::get('/borrowings/overdue', [BorrowingApiController::class, 'overdue']);
        Route::post('/borrowings', [BorrowingApiController::class, 'store']);
    });
});
```

### API Controller - Book API

File: `app/Http/Controllers/Api/BookApiController.php`

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookApiController extends Controller
{
    public function index()
    {
        $books = Book::with(['category', 'shelf'])
            ->available()
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $books,
        ]);
    }

    public function show(Book $book)
    {
        $book->load(['category', 'shelf', 'activeBorrowings']);

        return response()->json([
            'success' => true,
            'data' => $book,
        ]);
    }

    public function search(Request $request)
    {
        $search = $request->get('q');

        $books = Book::with(['category', 'shelf'])
            ->search($search)
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $books,
        ]);
    }

    public function byCategory(Category $category)
    {
        $books = Book::with('shelf')
            ->where('category_id', $category->id)
            ->available()
            ->paginate(20);

        return response()->json([
            'success' => true,
            'category' => $category,
            'data' => $books,
        ]);
    }

    public function byBarcode($barcode)
    {
        $book = Book::with(['category', 'shelf'])
            ->where('barcode', $barcode)
            ->first();

        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Buku tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $book,
        ]);
    }

    public function categories()
    {
        $categories = Category::withCount('books')->get();

        return response()->json([
            'success' => true,
            'data' => $categories,
        ]);
    }
}
```

---

## Dokumentasi Lengkap Selesai!

### Rangkuman File yang Dibuat:

1. **LIBRARY_SYSTEM_COMPLETE_GUIDE.md** - Setup, Database, Models
2. **LIBRARY_SYSTEM_PART2_MIDDLEWARE_CONTROLLERS.md** - Middleware & Controllers (Books, Categories, Shelves, Members)
3. **LIBRARY_SYSTEM_PART3_TRANSACTIONS_REPORTS.md** - Transaction Controllers, Reports & Routes
4. **LIBRARY_SYSTEM_PART4_SEEDERS_VIEWS_API.md** - Seeders, Factories, Views & API

### Langkah Selanjutnya:

1. Install Laravel 11: `composer create-project laravel/laravel library-system`
2. Copy semua kode dari dokumentasi ke file yang sesuai
3. Jalankan: `php artisan migrate:fresh --seed`
4. Compile assets: `npm install && npm run dev`
5. Jalankan server: `php artisan serve`

### Login Default:
- **Admin**: admin@library.com / password
- **Librarian**: librarian@library.com / password
- **Member**: member@library.com / password

---

Sistem perpustakaan sudah siap digunakan dengan fitur lengkap!
