# Aplikasi Manajemen Tiket Bioskop - CinemaHub

## Ringkasan Aplikasi

Aplikasi **CinemaHub** adalah sistem manajemen tiket bioskop yang dibangun dengan **Laravel 12** dengan fitur lengkap untuk mengelola film, studio, jadwal tayang, dan pembelian tiket.

## Fitur-Fitur Utama

### 1. **Autentikasi User**
- ✅ Register (Pendaftaran akun baru)
- ✅ Login dengan email dan password
- ✅ Logout
- ✅ Role-based access (Admin dan User Biasa)

### 2. **Manajemen Data (CRUD)**

#### Admin Panel:
- **Manajemen Film**
  - Create: Tambah film baru
  - Read: Lihat daftar film dengan pagination
  - Update: Edit informasi film
  - Delete: Hapus film
  - Fitur: Upload poster, status film (now_playing, coming_soon, ended)

- **Manajemen Studio**
  - Create: Tambah studio baru
  - Read: Lihat daftar studio
  - Update: Edit data studio
  - Delete: Hapus studio
  - Info: Kapasitas, tipe, fasilitas

- **Manajemen Jadwal (Showtime)**
  - Create: Buat jadwal tayang baru
  - Read: Lihat semua jadwal
  - Update: Ubah jadwal
  - Delete: Hapus jadwal (jika belum ada tiket)
  - Validasi: Cek konflik jadwal studio

- **Manajemen Tiket**
  - Read: Lihat semua tiket yang terjual
  - Update: Ubah status pembayaran (pending, paid, cancelled)
  - Update: Ubah status tiket (active, used, cancelled)
  - Delete: Hapus tiket
  - Report: Statistik tiket dan pendapatan

### 3. **User Panel (Pengguna Biasa)**
- **Halaman Utama**: Lihat film yang sedang tayang dan segera hadir
- **Detail Film**: Lihat sinopsis, rating, dan jadwal tayang
- **Pemesanan Tiket**:
  - Pilih jadwal tayang
  - Pilih kursi yang tersedia
  - Validasi kapasitas dan ketersediaan
  - Sistem nomor tiket otomatis
- **Checkout**: Lihat ringkasan tiket sebelum pembayaran
- **Dashboard**: Lihat tiket yang sudah dipesan
- **Batalkan Tiket**: Fitur pembatalan

### 4. **Admin Dashboard**
- Statistik total: Film, Studio, Jadwal, Tiket
- Statistik pengguna: User biasa, Admin
- Total pendapatan: Dari tiket terjual
- Tiket terbaru: Melihat tiket terkini
- Menu akses cepat ke semua manajemen

### 5. **Validasi Data**
- ✅ Validasi input kosong
- ✅ Validasi format email
- ✅ Validasi kapasitas kursi studio
- ✅ Validasi konflik jadwal
- ✅ Validasi ketersediaan kursi
- ✅ Validasi password dengan rules Laravel

## Informasi Login Test

### Admin Account:
- **Email**: admin@cinemahub.com
- **Password**: password123
- **Role**: Admin (Akses ke Admin Panel)

### User Account (Sample):
- **Email**: budi@example.com (atau siti@example.com)
- **Password**: password123
- **Role**: User Biasa (Akses ke booking tiket)

## Struktur Database

### Tables:
1. **users** - Data pengguna (Admin & User)
2. **movies** - Data film
3. **studios** - Data studio/ruang pemutaran
4. **showtimes** - Jadwal tayang film
5. **tickets** - Data tiket pembelian

## Cara Menggunakan

### Untuk Admin:
1. Login dengan email: `admin@cinemahub.com`
2. Password: `password123`
3. Masuk ke Admin Dashboard
4. Kelola Film → Create/Read/Update/Delete film
5. Kelola Studio → Atur studio dengan kapasitas
6. Kelola Jadwal → Buat jadwal tayang untuk film
7. Kelola Tiket → Monitor tiket yang terjual

### Untuk User Biasa:
1. Register akun baru (atau login jika sudah ada)
2. Lihat daftar film yang sedang tayang di Beranda
3. Klik "Pesan Tiket" pada film pilihan
4. Pilih jadwal tayang
5. Pilih nomor kursi yang kosong
6. Lanjut ke Checkout
7. Konfirmasi pembayaran
8. Lihat tiket di Dashboard

## Struktur Project

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── Admin/
│   │   │   ├── DashboardController.php
│   │   │   ├── MovieController.php
│   │   │   ├── StudioController.php
│   │   │   ├── ShowtimeController.php
│   │   │   └── TicketController.php
│   │   └── User/
│   │       ├── HomeController.php
│   │       └── BookingController.php
│   └── Middleware/
│       ├── IsAdmin.php
│       └── IsUser.php
├── Models/
│   ├── User.php
│   ├── Movie.php
│   ├── Studio.php
│   ├── Showtime.php
│   └── Ticket.php
database/
├── migrations/
│   ├── create_users_table
│   ├── create_movies_table
│   ├── create_studios_table
│   ├── create_showtimes_table
│   └── create_tickets_table
└── seeders/
    └── DatabaseSeeder.php (data contoh)
resources/
├── layouts/
│   └── app.blade.php (layout utama)
├── auth/
│   ├── login.blade.php
│   └── register.blade.php
├── admin/
│   ├── dashboard.blade.php
│   ├── movies/ (CRUD views)
│   ├── studios/ (CRUD views)
│   ├── showtimes/ (CRUD views)
│   └── tickets/ (views)
└── user/
    ├── home.blade.php
    ├── dashboard.blade.php
    ├── movie/
    │   └── show.blade.php
    └── booking/
        ├── show.blade.php
        └── checkout.blade.php
routes/
└── web.php (semua routes)
```

## Fitur Keamanan

- ✅ Role-based middleware (IsAdmin, IsUser)
- ✅ Password hashing
- ✅ CSRF protection
- ✅ Autentikasi check pada routes
- ✅ User-specific data validation (tiket hanya pemilik yang bisa ubah)

## Teknologi yang Digunakan

- **Framework**: Laravel 12
- **Database**: MySQL
- **Frontend**: Bootstrap 5, Blade Template
- **Icons**: Bootstrap Icons
- **PHP**: 8.2+

## Cara Menjalankan Project

```bash
# 1. Install dependencies
composer install

# 2. Setup environment
cp .env.example .env
php artisan key:generate

# 3. Konfigurasi database di .env
# DB_DATABASE=tiket_bioskop
# DB_USERNAME=root
# DB_PASSWORD=

# 4. Jalankan migration dan seeding
php artisan migrate:fresh --seed

# 5. Jalankan server
php artisan serve

# 6. Akses di browser
http://127.0.0.1:8000
```

## Notes

- Database sudah di-seed dengan data contoh
- Poster film menggunakan placeholder image
- Seat number validation sudah terintegrasi
- Automatic ticket number generation dengan prefix "TKT-"
- Sistem pembayaran adalah simulasi (tidak real payment gateway)

## Status: ✅ SELESAI

Semua fitur yang diminta sudah terimplementasi:
- ✅ Framework Laravel 12
- ✅ CRUD lengkap untuk semua data
- ✅ Autentikasi Login/Register/Logout
- ✅ Validasi data
- ✅ Role-based access (Admin & User)
- ✅ Interface yang baik dan user-friendly
