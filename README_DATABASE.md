# Cara Menghubungkan Project Laravel ke Database SMKN-4-Gallery

## Overview
Project Laravel ini sudah dikonfigurasi untuk terhubung ke database MySQL `smkn-4-gallery` yang memiliki 8 tabel:
- foto
- gallery  
- kategori
- komentar
- petugas
- posts
- profile
- users

## Langkah-langkah Konfigurasi

### 1. Konfigurasi Database
File `.env` sudah dikonfigurasi dengan pengaturan berikut:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smkn-4-gallery
DB_USERNAME=root
DB_PASSWORD=
```

### 2. Model yang Sudah Dibuat
Berikut adalah model-model Laravel yang sudah dikonfigurasi untuk bekerja dengan tabel yang ada:

#### Model Foto (`app/Models/Foto.php`)
- Tabel: `foto`
- Relasi: belongsTo User, belongsTo Kategori, hasMany Komentar
- Fillable fields: judul, deskripsi, file_path, kategori_id, user_id

#### Model Gallery (`app/Models/Gallery.php`)
- Tabel: `gallery`
- Relasi: belongsTo User, belongsToMany Foto
- Fillable fields: nama, deskripsi, cover_image, user_id

#### Model Kategori (`app/Models/Kategori.php`)
- Tabel: `kategori`
- Relasi: hasMany Foto
- Fillable fields: nama, deskripsi

#### Model Komentar (`app/Models/Komentar.php`)
- Tabel: `komentar`
- Relasi: belongsTo User, belongsTo Foto
- Fillable fields: isi, user_id, foto_id

#### Model Petugas (`app/Models/Petugas.php`)
- Tabel: `petugas`
- Relasi: belongsTo User
- Fillable fields: nama, email, password, role, status

#### Model Post (`app/Models/Post.php`)
- Tabel: `posts`
- Relasi: belongsTo User
- Fillable fields: judul, konten, slug, user_id, status

#### Model Profile (`app/Models/Profile.php`)
- Tabel: `profile`
- Relasi: belongsTo User
- Fillable fields: user_id, nama_lengkap, bio, avatar, alamat, telepon, website

#### Model User (`app/Models/User.php`)
- Tabel: `users`
- Relasi: hasMany Foto, hasMany Gallery, hasMany Komentar, hasMany Post, hasOne Profile

### 3. Controller yang Sudah Dibuat
- `FotoController` - untuk mengelola data foto
- `GalleryController` - untuk mengelola data gallery
- `KategoriController` - untuk mengelola data kategori

### 4. Routes yang Tersedia
```
GET /fotos - Menampilkan daftar foto
GET /fotos/create - Form tambah foto
POST /fotos - Menyimpan foto baru
GET /fotos/{id} - Menampilkan detail foto
GET /fotos/{id}/edit - Form edit foto
PUT /fotos/{id} - Update foto
DELETE /fotos/{id} - Hapus foto

GET /galleries - Menampilkan daftar gallery
GET /kategoris - Menampilkan daftar kategori
GET /test-db - Test koneksi database
```

## Cara Testing Koneksi Database

### 1. Jalankan Server Laravel
```bash
php artisan serve
```

### 2. Test Koneksi Database
Buka browser dan akses: `http://localhost:8000/test-db`

Response yang diharapkan:
```json
{
    "status": "success",
    "message": "Database terhubung dengan sukses!",
    "tables": [...],
    "counts": {
        "foto": 0,
        "gallery": 0,
        "kategori": 0,
        "komentar": 0,
        "petugas": 0,
        "posts": 0,
        "profile": 0,
        "users": 0
    }
}
```

### 3. Akses Halaman Foto
Buka browser dan akses: `http://localhost:8000/fotos`

## Struktur Database yang Diharapkan

### Tabel foto
- id (primary key)
- judul (varchar)
- deskripsi (text)
- file_path (varchar)
- kategori_id (foreign key)
- user_id (foreign key)
- created_at, updated_at

### Tabel gallery
- id (primary key)
- nama (varchar)
- deskripsi (text)
- cover_image (varchar)
- user_id (foreign key)
- created_at, updated_at

### Tabel kategori
- id (primary key)
- nama (varchar)
- deskripsi (text)
- created_at, updated_at

### Tabel komentar
- id (primary key)
- isi (text)
- user_id (foreign key)
- foto_id (foreign key)
- created_at, updated_at

### Tabel petugas
- id (primary key)
- nama (varchar)
- email (varchar)
- password (varchar)
- role (varchar)
- status (varchar)
- created_at, updated_at

### Tabel posts
- id (primary key)
- judul (varchar)
- konten (text)
- slug (varchar)
- user_id (foreign key)
- status (varchar)
- created_at, updated_at

### Tabel profile
- id (primary key)
- user_id (foreign key)
- nama_lengkap (varchar)
- bio (text)
- avatar (varchar)
- alamat (text)
- telepon (varchar)
- website (varchar)
- created_at, updated_at

### Tabel users
- id (primary key)
- name (varchar)
- email (varchar)
- email_verified_at (timestamp)
- password (varchar)
- remember_token (varchar)
- created_at, updated_at

## Troubleshooting

### 1. Error "Database connection failed"
- Pastikan MySQL server berjalan
- Pastikan database `smkn-4-gallery` sudah dibuat
- Periksa username dan password di file `.env`

### 2. Error "Table not found"
- Pastikan tabel-tabel sudah dibuat di database
- Periksa nama tabel di model Laravel

### 3. Error "Migration table not found"
- Jalankan: `php artisan migrate:install`

## Next Steps

1. Buat view untuk form create dan edit foto
2. Implementasikan upload file untuk foto
3. Buat sistem autentikasi
4. Buat dashboard admin
5. Implementasikan fitur komentar
6. Buat API untuk mobile app

## Catatan Penting

- Pastikan folder `storage/app/public` sudah ada dan writable
- Jalankan `php artisan storage:link` untuk membuat symbolic link
- Pastikan ekstensi PHP MySQL sudah terinstall
- Backup database sebelum melakukan perubahan struktur 