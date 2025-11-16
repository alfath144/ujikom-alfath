# Kategori Management - SMKN 4 Gallery

## Overview
Sistem manajemen kategori untuk galeri foto SMKN 4. Fitur ini memungkinkan pengguna untuk mengelola kategori foto dengan operasi CRUD lengkap.

## Fitur yang Tersedia

### 1. **Index (Daftar Kategori)**
- **URL**: `/kategoris`
- **Method**: GET
- **Fitur**: 
  - Menampilkan semua kategori dalam format tabel
  - Informasi: nama, deskripsi, jumlah foto, tanggal dibuat
  - Tombol aksi: lihat detail, edit, hapus
  - Tombol tambah kategori baru

### 2. **Create (Tambah Kategori)**
- **URL**: `/kategoris/create`
- **Method**: GET
- **Fitur**:
  - Form untuk menambah kategori baru
  - Validasi input (nama wajib, deskripsi opsional)
  - Redirect ke daftar kategori setelah berhasil

### 3. **Store (Simpan Kategori)**
- **URL**: `/kategoris`
- **Method**: POST
- **Fitur**:
  - Menyimpan kategori baru ke database
  - Validasi data input
  - Flash message sukses

### 4. **Show (Detail Kategori)**
- **URL**: `/kategoris/{id}`
- **Method**: GET
- **Fitur**:
  - Menampilkan detail lengkap kategori
  - Informasi kategori lengkap
  - Daftar foto dalam kategori tersebut
  - Tombol aksi: edit, hapus, kembali

### 5. **Edit (Edit Kategori)**
- **URL**: `/kategoris/{id}/edit`
- **Method**: GET
- **Fitur**:
  - Form edit dengan data yang sudah terisi
  - Validasi input
  - Informasi kategori yang sedang diedit

### 6. **Update (Update Kategori)**
- **URL**: `/kategoris/{id}`
- **Method**: PUT/PATCH
- **Fitur**:
  - Mengupdate data kategori
  - Validasi data input
  - Flash message sukses

### 7. **Destroy (Hapus Kategori)**
- **URL**: `/kategoris/{id}`
- **Method**: DELETE
- **Fitur**:
  - Menghapus kategori
  - Konfirmasi sebelum penghapusan
  - Flash message sukses

## Struktur Database

### Tabel: `kategori`
```sql
- id (Primary Key, Auto Increment)
- nama (VARCHAR 255, Required)
- deskripsi (TEXT, Nullable)
- created_at (Timestamp)
- updated_at (Timestamp)
```

### Relasi
- `Kategori` has many `Foto`
- `Foto` belongs to `Kategori`

## File yang Dibuat

### Controller
- `app/Http/Controllers/KategoriController.php` - Logika bisnis untuk CRUD kategori

### Views
- `resources/views/kategoris/index.blade.php` - Halaman daftar kategori
- `resources/views/kategoris/create.blade.php` - Form tambah kategori
- `resources/views/kategoris/show.blade.php` - Halaman detail kategori
- `resources/views/kategoris/edit.blade.php` - Form edit kategori

### Seeder
- `database/seeders/KategoriSeeder.php` - Data sample kategori

## Cara Penggunaan

### 1. Akses Halaman Kategori
```
http://127.0.0.1:8000/kategoris
```

### 2. Tambah Kategori Baru
1. Klik tombol "Tambah Kategori" di halaman index
2. Isi form dengan nama dan deskripsi
3. Klik "Simpan Kategori"

### 3. Edit Kategori
1. Klik tombol edit (ikon pensil) pada kategori yang ingin diedit
2. Ubah data yang diperlukan
3. Klik "Update Kategori"

### 4. Hapus Kategori
1. Klik tombol hapus (ikon tempat sampah) pada kategori yang ingin dihapus
2. Konfirmasi penghapusan
3. Kategori akan dihapus

### 5. Lihat Detail Kategori
1. Klik tombol lihat (ikon mata) pada kategori yang ingin dilihat
2. Halaman detail akan menampilkan informasi lengkap dan foto dalam kategori

## Fitur Tambahan

### Validasi
- Nama kategori wajib diisi
- Deskripsi maksimal 1000 karakter
- Validasi server-side dan client-side

### UI/UX
- Desain responsif dengan Bootstrap 5
- Icon Font Awesome untuk visual yang menarik
- Gradient warna yang modern
- Hover effects dan transisi
- Alert messages untuk feedback user

### Keamanan
- CSRF protection pada semua form
- Middleware authentication untuk akses
- Validasi input untuk mencegah XSS

## Troubleshooting

### Jika halaman tidak bisa diakses:
1. Pastikan sudah login (authentication)
2. Periksa route sudah terdaftar: `php artisan route:list`
3. Periksa database connection

### Jika ada error database:
1. Jalankan migration: `php artisan migrate`
2. Periksa struktur tabel: `php artisan migrate:status`
3. Reset database jika perlu: `php artisan migrate:fresh`

### Jika ada error view:
1. Periksa file view ada di folder yang benar
2. Periksa syntax Blade template
3. Clear view cache: `php artisan view:clear`

## Dependencies
- Laravel 10+
- Bootstrap 5.3.0
- Font Awesome 6.0.0
- MySQL/MariaDB

## Support
Untuk bantuan teknis atau pertanyaan, silakan hubungi tim development SMKN 4. 