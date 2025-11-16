# Gallery Management - SMKN 4 Gallery

## Overview
Sistem manajemen gallery untuk galeri foto SMKN 4. Fitur ini memungkinkan pengguna untuk membuat, mengelola, dan mengorganisir koleksi foto dalam gallery dengan operasi CRUD lengkap.

## Fitur yang Tersedia

### 1. **Index (Kelola Gallery)**
- **URL**: `/galleries`
- **Method**: GET
- **Fitur**: 
  - Menampilkan semua gallery dalam format grid card
  - Cover image untuk setiap gallery
  - Informasi: nama, deskripsi, kategori, jumlah foto, pembuat
  - Tombol aksi: lihat detail, edit, hapus
  - Tombol buat gallery baru

### 2. **Create (Buat Gallery Baru)**
- **URL**: `/galleries/create`
- **Method**: GET
- **Fitur**:
  - Form untuk membuat gallery baru
  - Upload cover image (wajib)
  - Upload multiple foto sekaligus (wajib)
  - Pilih kategori gallery
  - Drag & drop untuk upload foto
  - Preview foto sebelum upload

### 3. **Store (Simpan Gallery)**
- **URL**: `/galleries`
- **Method**: POST
- **Fitur**:
  - Menyimpan gallery baru ke database
  - Upload dan simpan cover image
  - Upload dan simpan multiple foto
  - Validasi data input
  - Flash message sukses

### 4. **Show (Detail Gallery)**
- **URL**: `/galleries/{id}`
- **Method**: GET
- **Fitur**:
  - Hero section dengan cover image
  - Statistik gallery (jumlah foto, kategori, pembuat, tanggal)
  - Informasi lengkap gallery
  - Grid layout semua foto dalam gallery
  - Tombol aksi untuk setiap foto
  - Tombol edit dan hapus gallery

### 5. **Edit (Edit Gallery)**
- **URL**: `/galleries/{id}/edit`
- **Method**: GET
- **Fitur**:
  - Form edit dengan data yang sudah terisi
  - Edit nama, deskripsi, dan kategori
  - Ganti cover image (opsional)
  - Tambah foto baru ke gallery
  - Kelola foto yang sudah ada
  - Hapus foto dari gallery

### 6. **Update (Update Gallery)**
- **URL**: `/galleries/{id}`
- **Method**: PUT/PATCH
- **Fitur**:
  - Mengupdate data gallery
  - Upload cover image baru (jika ada)
  - Tambah foto baru (jika ada)
  - Validasi data input
  - Flash message sukses

### 7. **Destroy (Hapus Gallery)**
- **URL**: `/galleries/{id}`
- **Method**: DELETE
- **Fitur**:
  - Menghapus gallery beserta semua foto
  - Konfirmasi sebelum penghapusan
  - Hapus file fisik dari storage
  - Flash message sukses

### 8. **Remove Photo (Hapus Foto dari Gallery)**
- **URL**: `/galleries/{gallery}/photos/{photo}`
- **Method**: DELETE
- **Fitur**:
  - Hapus foto spesifik dari gallery
  - Hapus file fisik dari storage
  - Konfirmasi sebelum penghapusan

## Struktur Database

### Tabel: `gallery`
```sql
- id (Primary Key, Auto Increment)
- nama (VARCHAR 255, Required)
- deskripsi (TEXT, Nullable)
- cover_image (VARCHAR, Required)
- kategori_id (Foreign Key, Required)
- user_id (Foreign Key, Required)
- created_at (Timestamp)
- updated_at (Timestamp)
```

### Tabel: `foto`
```sql
- id (Primary Key, Auto Increment)
- judul (VARCHAR 255, Required)
- deskripsi (TEXT, Nullable)
- file (VARCHAR, Required)
- kategori_id (Foreign Key, Required)
- gallery_id (Foreign Key, Required)
- user_id (Foreign Key, Required)
- created_at (Timestamp)
- updated_at (Timestamp)
```

### Relasi
- `Gallery` belongs to `User` (pembuat)
- `Gallery` belongs to `Kategori`
- `Gallery` has many `Foto`
- `Foto` belongs to `Gallery`
- `Foto` belongs to `Kategori`
- `Foto` belongs to `User`

## File yang Dibuat

### Controller
- `app/Http/Controllers/GalleryController.php` - Logika bisnis untuk CRUD gallery

### Views
- `resources/views/galleries/index.blade.php` - Halaman daftar gallery
- `resources/views/galleries/create.blade.php` - Form buat gallery baru
- `resources/views/galleries/show.blade.php` - Halaman detail gallery
- `resources/views/galleries/edit.blade.php` - Form edit gallery

### Seeder
- `database/seeders/GallerySeeder.php` - Data sample gallery

### Routes
- `Route::resource('galleries', GalleryController::class)` - Resource routes
- `Route::delete('/galleries/{gallery}/photos/{photo}', [GalleryController::class, 'removePhoto'])` - Remove photo route

## Cara Penggunaan

### 1. Akses Halaman Gallery
```
http://127.0.0.1:8000/galleries
```

### 2. Buat Gallery Baru
1. Klik tombol "Buat Gallery Baru"
2. Isi nama gallery dan pilih kategori
3. Upload cover image (gambar utama gallery)
4. Upload multiple foto (drag & drop atau klik pilih file)
5. Klik "Buat Gallery"

### 3. Lihat Detail Gallery
1. Klik tombol lihat (ikon mata) pada gallery yang ingin dilihat
2. Halaman detail akan menampilkan:
   - Cover image besar
   - Statistik gallery
   - Informasi lengkap
   - Grid semua foto dalam gallery

### 4. Edit Gallery
1. Klik tombol edit (ikon pensil) pada gallery
2. Edit nama, deskripsi, atau kategori
3. Ganti cover image jika diperlukan
4. Tambah foto baru ke gallery
5. Hapus foto yang tidak diinginkan
6. Klik "Update Gallery"

### 5. Hapus Gallery
1. Klik tombol hapus (ikon tempat sampah) pada gallery
2. Konfirmasi penghapusan
3. Gallery beserta semua foto akan dihapus

### 6. Hapus Foto dari Gallery
1. Di halaman detail atau edit gallery
2. Hover pada foto yang ingin dihapus
3. Klik tombol hapus (ikon tempat sampah)
4. Konfirmasi penghapusan

## Fitur Tambahan

### Upload Multiple Foto
- **Drag & Drop**: Seret foto langsung ke area upload
- **Multiple Selection**: Pilih beberapa foto sekaligus
- **Preview**: Lihat preview foto sebelum upload
- **Validation**: Validasi tipe file dan ukuran (max 2MB)

### Cover Image Management
- **Required**: Setiap gallery harus memiliki cover image
- **Preview**: Lihat preview cover image sebelum upload
- **Update**: Ganti cover image tanpa membuat gallery baru

### Photo Organization
- **Grid Layout**: Tampilan foto dalam grid yang rapi
- **Hover Effects**: Efek hover dengan tombol aksi
- **Individual Actions**: Hapus foto satu per satu
- **Bulk Upload**: Upload banyak foto sekaligus

### UI/UX Features
- **Responsive Design**: Tampilan yang responsif di semua device
- **Modern Cards**: Card design yang menarik untuk gallery
- **Gradient Colors**: Warna gradient yang modern
- **Smooth Animations**: Transisi dan hover effects yang halus
- **Icon Integration**: Font Awesome icons untuk visual yang baik

## Storage Structure

```
storage/app/public/
├── gallery-covers/     # Cover image gallery
├── gallery-photos/     # Foto dalam gallery
└── ...
```

## Validasi

### Gallery
- Nama: wajib, maksimal 255 karakter
- Kategori: wajib, harus ada di database
- Cover Image: wajib, tipe image, maksimal 2MB
- Deskripsi: opsional, maksimal 1000 karakter

### Foto
- File: wajib, tipe image (jpeg, png, jpg, gif)
- Ukuran: maksimal 2MB per foto
- Multiple: bisa upload beberapa foto sekaligus

## Keamanan

- **Authentication**: Hanya user yang login yang bisa akses
- **CSRF Protection**: Semua form dilindungi CSRF token
- **File Validation**: Validasi tipe dan ukuran file
- **Storage Security**: File disimpan di storage yang aman
- **User Authorization**: User hanya bisa edit gallery miliknya

## Troubleshooting

### Jika upload foto gagal:
1. Periksa permission folder storage
2. Jalankan `php artisan storage:link`
3. Periksa ukuran file (max 2MB)
4. Periksa tipe file (hanya image)

### Jika gallery tidak muncul:
1. Periksa database connection
2. Jalankan seeder: `php artisan db:seed --class=GallerySeeder`
3. Periksa relasi model

### Jika cover image tidak tampil:
1. Periksa symbolic link storage
2. Jalankan `php artisan storage:link`
3. Periksa path file di database

## Dependencies
- Laravel 10+
- Bootstrap 5.3.0
- Font Awesome 6.0.0
- MySQL/MariaDB
- File storage system

## Support
Untuk bantuan teknis atau pertanyaan, silakan hubungi tim development SMKN 4. 