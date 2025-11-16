# 🔧 Fix Agenda Upload & Update - Step by Step

## ⚠️ Issue yang Harus Diperbaiki

1. ❌ **Error**: `Unknown column 'updated_by' in 'field list'`
2. ❌ **Image broken** - tidak tampil thumbnail
3. ❌ **Upload/Update with image failed**

---

## 🎯 SOLUTION - Pilih Salah Satu

### Option 1: Menggunakan Artisan Migration (Recommended)

**Buka Terminal/CMD di folder project:**

```bash
# Windows XAMPP
cd c:\xampp\htdocs\smkn-4-gallery
c:\xampp\php\php.exe artisan migrate

# Atau
php artisan migrate
```

✅ Ini akan menjalankan migration terbaru yang menambahkan kolom `updated_by` dan `created_by`.

---

### Option 2: Manual SQL di phpMyAdmin

1. **Buka phpMyAdmin** → `http://localhost/phpmyadmin`
2. **Pilih database** `smkn_4_gallery` (atau nama database Anda)
3. **Klik tab "SQL"**
4. **Copy & Paste SQL berikut**, lalu klik **"Go"**:

```sql
-- Add missing columns to agendas table
ALTER TABLE `agendas` 
ADD COLUMN IF NOT EXISTS `created_by` BIGINT UNSIGNED NULL AFTER `image`,
ADD COLUMN IF NOT EXISTS `updated_by` BIGINT UNSIGNED NULL AFTER `created_by`;

-- Verify columns exist
SELECT 
    COLUMN_NAME,
    DATA_TYPE,
    IS_NULLABLE
FROM INFORMATION_SCHEMA.COLUMNS 
WHERE TABLE_NAME = 'agendas' 
  AND TABLE_SCHEMA = DATABASE()
  AND COLUMN_NAME IN ('created_by', 'updated_by', 'image')
ORDER BY ORDINAL_POSITION;
```

5. **Check hasil** - harus muncul 3 baris:
   - `image` (varchar, YES)
   - `created_by` (bigint, YES)
   - `updated_by` (bigint, YES)

✅ **DONE!**

---

### Option 3: Gunakan File SQL yang Sudah Dibuat

1. **Buka phpMyAdmin**
2. **Import file**: `FIX_AGENDAS_TABLE.sql`
3. **Klik "Go"**

---

## 🖼️ Fix Broken Images

### Step 1: Pastikan Storage Link Ada

```bash
# Windows XAMPP
c:\xampp\php\php.exe artisan storage:link

# Atau manual symbolic link
mklink /D "c:\xampp\htdocs\smkn-4-gallery\public\storage" "c:\xampp\htdocs\smkn-4-gallery\storage\app\public"
```

### Step 2: Verify Storage Structure

Check apakah folder ini ada:
```
storage/app/public/
├── agendas/          ← Agenda images ada di sini
├── fotos/
├── gallery-covers/
└── information/

public/
└── storage/          ← Harus symlink ke storage/app/public
```

### Step 3: Test Upload

1. **Buka** `http://127.0.0.1:8000/agenda_admin`
2. **Create New Agenda** dengan image
3. **Image harus muncul** sebagai thumbnail di table
4. **Test Edit** dengan upload image baru

---

## ✅ Verification Checklist

Setelah menjalankan salah satu option di atas:

- [ ] ✅ Create agenda TANPA image → Success
- [ ] ✅ Create agenda DENGAN image → Success + thumbnail tampil
- [ ] ✅ Update agenda TANPA ganti image → Success
- [ ] ✅ Update agenda DENGAN image baru → Success + thumbnail update
- [ ] ✅ Delete agenda → Success + image file terhapus
- [ ] ✅ Thumbnail di table tampil dengan baik
- [ ] ✅ Image di detail modal tampil
- [ ] ✅ Image di public page `/agenda_public` tampil

---

## 🐛 Troubleshooting

### Error masih muncul setelah migration?

```sql
-- Check kolom di database
DESCRIBE agendas;
```

Harus ada:
- `id`
- `title`
- `description`
- `category_id`
- `status`
- `date`
- `time_start`
- `time_end`
- `until_complete`
- `location`
- `image`
- **`created_by`** ← HARUS ADA
- **`updated_by`** ← HARUS ADA
- `created_at`
- `updated_at`

### Image tidak tampil?

1. **Check browser console** (F12) - ada error?
2. **Check actual path**:
   ```
   Right click thumbnail → Inspect
   Check src="/storage/agendas/xxx.jpg"
   ```
3. **Manual check file exists**:
   ```
   Buka: storage/app/public/agendas/
   File ada disitu? ✅
   ```
4. **Check public/storage**:
   ```bash
   dir public\storage     # Windows
   ls -la public/storage  # Linux/Mac
   ```
   Harus muncul → `<SYMLINK>` atau `<SYMLINKD>`

### Permission Error (Linux only)

```bash
sudo chown -R www-data:www-data storage
sudo chmod -R 775 storage
sudo chmod -R 775 public/storage
```

---

## 🎉 Test Final

Setelah semua fix:

1. **Create** agenda baru dengan image
2. **Refresh** page
3. **Thumbnail harus tampil** ✅
4. **Click Eye icon** → Detail modal harus show image ✅
5. **Edit** agenda tersebut
6. **Upload image baru** 
7. **Save**
8. **Thumbnail harus update** ✅
9. **Buka public page** `/agenda_public`
10. **Image harus tampil di timeline** ✅

---

**Need Help?** Check error di:
- Browser Console (F12)
- Laravel Log: `storage/logs/laravel.log`
- PHP Error Log: `c:\xampp\php\logs\php_error_log`
