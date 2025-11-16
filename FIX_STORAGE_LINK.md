# Fix Storage Link - IMPORTANT!

## Jika Images Masih Broken

Jika gambar masih tidak muncul setelah update, jalankan command ini:

### Windows (XAMPP)
```bash
# Buka terminal di folder project
cd c:\xampp\htdocs\smkn-4-gallery

# Jalankan salah satu command berikut:

# Option 1: Menggunakan PHP langsung
c:\xampp\php\php.exe artisan storage:link

# Option 2: Menggunakan artisan
php artisan storage:link

# Option 3: Manual symbolic link
mklink /D "c:\xampp\htdocs\smkn-4-gallery\public\storage" "c:\xampp\htdocs\smkn-4-gallery\storage\app\public"
```

### Linux/Mac
```bash
php artisan storage:link
```

## Verify Storage Link

Cek apakah folder `public/storage` ada dan merupakan symlink ke `storage/app/public`:

```bash
# Windows
dir public\storage

# Linux/Mac
ls -la public/storage
```

## File Struktur yang Benar

```
storage/
  └── app/
      └── public/
          ├── agendas/          ← Images agenda disimpan di sini
          ├── fotos/            ← Photo files
          ├── gallery-covers/   ← Gallery cover images
          └── information/      ← Information images

public/
  └── storage/                  ← Symlink ke storage/app/public
```

## Troubleshooting

### 1. Storage link sudah ada tapi masih broken
```bash
# Hapus link lama
rmdir public\storage   # Windows
rm public/storage      # Linux/Mac

# Buat ulang
php artisan storage:link
```

### 2. Permission Error (Linux/Mac)
```bash
sudo chown -R www-data:www-data storage
sudo chmod -R 775 storage
```

### 3. Images masih tidak muncul
- Cek apakah file benar-benar ada di `storage/app/public/agendas/`
- Cek path di database apakah `agendas/filename.jpg` (bukan `storage/agendas/...`)
- Clear browser cache (Ctrl+Shift+Delete)
