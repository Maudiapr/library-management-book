
# Library Management Book

## Deskripsi Aplikasi

Library Management Book merupakan aplikasi berbasis web yang dirancang untuk membantu pengelolaan data buku perpustakaan secara terpusat, terstruktur, dan efisien.

Aplikasi ini memungkinkan pengguna untuk mengelola informasi buku, penulis, penerbit, kategori, serta jumlah stok buku. Aplikasi ini juga dilengkapi dengan sistem autentikasi, dashboard statistik, pencarian buku, dan pengelolaan profil pengguna.

Aplikasi ini dikembangkan sebagai bagian dari tugas besar mata kuliah pemrograman berbasis web.

## Fitur Utama

### Authentication
- Registrasi akun pengguna.
- Login menggunakan email dan password.
- Logout dan pengelolaan session pengguna.
- Password hashing dan CSRF Protection.
- Pembatasan akses halaman menggunakan authentication middleware.

### Dashboard
- Menampilkan jumlah buku yang tersedia.
- Menampilkan jumlah buku yang ditambahkan pada bulan berjalan.
- Menampilkan jumlah buku yang dihapus pada bulan berjalan.
- Menampilkan daftar buku.
- Pencarian buku berdasarkan informasi buku.

### Book Management
- Menambahkan data buku (Create).
- Melihat detail informasi buku (Read).
- Memperbarui informasi buku (Update).
- Menghapus buku menggunakan mekanisme Soft Deletes (Delete).
- Mengunggah dan memperbarui cover buku.
- Mengelola informasi penulis, penerbit, kategori, ISBN, tahun terbit, deskripsi, dan stok buku.
- Validasi data pada sisi frontend dan backend.

### Profile Management
- Menampilkan informasi profil pengguna.
- Memperbarui username dan email.
- Mengubah password.
- Menampilkan username dan avatar secara dinamis pada sidebar.

## Teknologi yang Digunakan

| Teknologi | Keterangan |
| --- | --- |
| Laravel 13 | Backend framework |
| PHP 8.4 | Backend programming language |
| SQLite | Relational database |
| Eloquent ORM | Database object-relational mapping |
| Blade | Template engine |
| Bootstrap 5 | Frontend CSS framework |
| Bootstrap Icons | Icon library |
| JavaScript | Frontend interactivity |
| Fetch API | Asynchronous HTTP request |
| Vite | Frontend asset bundler |
| Composer | PHP dependency management |
| NPM | JavaScript dependency management |
| Git & GitHub | Version control dan kolaborasi |

## Struktur Database

Aplikasi menggunakan enam tabel utama yang saling berelasi:

| Tabel | Keterangan |
| --- | --- |
| `users` | Menyimpan data akun pengguna |
| `books` | Menyimpan informasi buku |
| `authors` | Menyimpan informasi penulis |
| `publishers` | Menyimpan informasi penerbit |
| `categories` | Menyimpan kategori buku |
| `author_books` | Menyimpan relasi many-to-many antara buku dan penulis |

## Cara Menjalankan Aplikasi

### Prasyarat

Pastikan perangkat telah memiliki:

- PHP 8.3 atau lebih baru.
- Composer.
- Node.js dan NPM.
- Git.
- PHP SQLite Extension (`pdo_sqlite` dan `sqlite3`).

### 1. Clone Repository

```bash
git clone https://github.com/Maudiapr/library-management-book.git
cd library-management-book
```

### 2. Install Backend Dependencies

```bash
composer install
```

### 3. Install Frontend Dependencies

```bash
npm install
```

### 4. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

### 5. Konfigurasi Database

Buat file database SQLite apabila belum tersedia.

```bash
touch database/database.sqlite
```

Pastikan konfigurasi database pada file `.env` menggunakan SQLite.

```env
DB_CONNECTION=sqlite
```

Hapus atau komentari konfigurasi `DB_DATABASE` apabila masih mengarah ke database MySQL.

### 6. Menjalankan Migration dan Seeder

Jalankan migration untuk membuat seluruh struktur tabel database.

```bash
php artisan migrate
```

Jalankan seeder untuk menambahkan data kategori awal.

```bash
php artisan db:seed --class=CategorySeeder
```

### 7. Membuat Storage Link

Storage link diperlukan agar cover buku yang telah diunggah dapat diakses melalui aplikasi.

```bash
php artisan storage:link
```

### 8. Menjalankan Aplikasi

Jalankan Laravel development server.

```bash
php artisan serve
```

Pada terminal terpisah, jalankan Vite development server.

```bash
npm run dev
```

Akses aplikasi melalui browser:

http://127.0.0.1:8000

Pengguna dapat melakukan registrasi akun terlebih dahulu sebelum mengakses dashboard dan fitur pengelolaan buku.

## Anggota Kelompok

| Nama | NIM | Kelas | Role |
| --- | --- | --- | --- |
| Rafi Asshidiqie Tanujaya | 10124010 | IF-1 | Backend Developer |
| Maudina Apriliani | 10124037 | IF-1 | Frontend Developer |

## Pembagian Tugas

### Backend Developer

- Perancangan struktur database dan relationship.
- Implementasi database migration dan seeder.
- Implementasi model menggunakan Eloquent ORM.
- Implementasi authentication dan authorization.
- Implementasi CRUD Book Management.
- Implementasi dashboard statistics dan pencarian buku.
- Implementasi profile management.
- Implementasi routing, controller, middleware, dan server-side validation.
- Integrasi backend dengan frontend.

### Frontend Developer

- Perancangan antarmuka aplikasi.
- Implementasi halaman Login dan Register.
- Implementasi halaman Dashboard.
- Implementasi halaman Add Book.
- Implementasi halaman Setting.
- Implementasi modal Detail, Edit, dan Delete Book.
- Implementasi layout, sidebar, dan navigasi.
- Styling menggunakan Bootstrap dan CSS.
- Implementasi interaksi antarmuka menggunakan JavaScript.

## Repository

GitHub: [Library Management Book](https://github.com/Maudiapr/library-management-book)

---

Library Management Book — Developed for Academic Purposes, 2026.
