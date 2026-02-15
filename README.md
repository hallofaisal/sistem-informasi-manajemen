Saya ingin kamu membuat sebuah website Sistem Informasi Manajemen (SIM) Perpustakaan menggunakan Django sebagai backend dan MySQL (Laragon) sebagai database. Buatkan proyek lengkap dengan struktur folder, kode, fitur, UI, API, model, migrasi, serta penjelasan implementasinya.

🔧 TEKNOLOGI WAJIB

Backend: Django 4+

Database: MySQL (via Laragon)

ORM: Django ORM

Frontend: Bootstrap/Tailwind (pilih yang terbaik)

Autentikasi: Django Auth

Upload file: ImageField (untuk cover buku)

🎯 A. BUATKANKAN SAYA hal-hal berikut secara lengkap:
1. STRUKTUR PROYEK

Buat struktur folder profesional:

sim_perpustakaan/
│ manage.py
│ requirements.txt
│ sim_perpustakaan/
│   ├── settings.py
│   ├── urls.py
│   ├── wsgi.py
│ perpustakaan/
│   ├── models.py
│   ├── views.py
│   ├── urls.py
│   ├── templates/
│   │    ├── base.html
│   │    ├── buku/
│   │    ├── anggota/
│   │    ├── peminjaman/
│   ├── forms.py
│   ├── static/
│   │    └── css/js/img

2. KONFIGURASI Django + MySQL

Tulis:

Pengaturan DATABASE di settings.py

Cara integrasi mysqlclient / pymysql

Pengaturan media & static

Cara run server & migrate

3. MODEL DATA (ERP)

Buat model lengkap yang siap dipakai:

Model:

Kategori

Buku

Anggota

Petugas / Admin (gunakan Django User)

Peminjaman

Pengembalian (atau flag pada Peminjaman)

Denda (otomatis dihitung)

Reservasi Buku (opsional)

Log Aktivitas

Setiap model harus memiliki:

relasi ForeignKey/OneToMany

validasi

fungsi str

metadata (ordering)

4. FITUR UTAMA WEBSITE

Tulis kode dan UI untuk:

A. Manajemen Buku

CRUD buku

Upload cover

Kategori buku

Stok buku

Halaman detail buku

B. Manajemen Anggota

Tambah anggota

Edit & hapus

Riwayat peminjaman anggota

Kartu anggota digital

C. Peminjaman & Pengembalian

Form peminjaman buku (admin/petugas)

Perhitungan denda otomatis

Pengembalian buku

Perpanjangan masa pinjam

Status buku (Tersedia, Dipinjam, Hilang)

D. Dashboard Admin

Grafik statistik peminjaman

Buku paling sering dipinjam

Laporan perpustakaan (PDF/Excel)

Jumlah anggota aktif

Buku overdue (terlambat)

E. Fitur Pengguna

Login / Register

Searching buku (judul, penulis, ISBN, kategori)

Reservasi buku online

List buku populer

Notifikasi keterlambatan (khayalan/opsional)

5. UI/FRONTEND

Buatkan:

A. Template HTML

base.html (navbar, footer, sidebar)

list buku

form buku

form peminjaman

dashboard admin

B. Styling

Gunakan Bootstrap atau Tailwind (pilih salah satu)

Buat tampilan rapi, modern, responsif

6. ROUTING

Buatkan URL routing lengkap:

/buku/
/buku/tambah/
/buku/edit/<id>/
/anggota/
/peminjaman/
/dashboard/
/login/
/logout/

7. VIEW & CONTROLLER

Berikan kode lengkap untuk:

List view

Create view

Update view

Delete view

Detail view

Authentication view

Gunakan:

Django function-based view atau class-based view

8. DOKUMENTASI API

Buat REST API untuk:

Buku

Anggota

Peminjaman

Pengembalian

Gunakan Django Rest Framework.

9. FITUR OPSIONAL (tambahkan jika bisa)

QR Code / Barcode untuk buku

Import & export Excel

E-Library (upload PDF)

Email reminder keterlambatan

🎯 TUJUAN AKHIR

Setelah prompt ini dijalankan, saya ingin mendapatkan:

✔ Proyek Django lengkap
✔ Model + Migrasi siap pakai
✔ Halaman UI lengkap
✔ CRUD semua modul
✔ Dashboard admin
✔ API berbasis DRF
✔ Template HTML rapi
✔ Penjelasan langkah instalasi
✔ Semua kode yang bisa langsung copy–paste