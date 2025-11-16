# SMKN 4 Gallery - Setup Instructions

## 🚀 Quick Setup

### 1. Clone/Import Project
```bash
git clone [repository-url]
cd smkn-4-gallery
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Database Setup
```bash
php artisan migrate
php artisan db:seed
```

### 5. **IMPORTANT: Fix Storage/Images**
```bash
php setup_storage.php
```

## 🔧 Manual Storage Fix (if needed)

If images are still broken, run these commands:

```bash
# Remove existing public/storage
rm -rf public/storage  # Linux/Mac
rmdir /s /q public\storage  # Windows

# Copy storage files to public
php setup_storage.php

# Or use artisan command
php artisan storage:sync
```

## 📁 Storage Structure

```
storage/app/public/
├── fotos/                 # Individual photos
├── gallery-covers/        # Gallery cover images
├── gallery-photos/        # Gallery photos
└── thumbs/               # Thumbnails

public/storage/           # Symlink/copy of storage/app/public
├── fotos/
├── gallery-covers/
├── gallery-photos/
└── thumbs/
```

## 🔄 Auto-Sync Storage

The system now automatically syncs storage files when:
- Uploading new photos
- Creating/editing galleries
- Any file operations

## 🛠️ Troubleshooting

### Images Still Broken?
1. Run `php setup_storage.php`
2. Check if `public/storage` exists
3. Verify file permissions
4. Check Laravel logs: `storage/logs/laravel.log`

### Windows Issues?
- Use `php setup_storage.php` instead of `php artisan storage:link`
- The script automatically copies files instead of creating symlinks

### Development Server
```bash
php artisan serve
```

## 📝 Notes

- **Windows Users**: Symlinks may not work, so files are copied instead
- **Production**: Ensure proper file permissions and web server configuration
- **Backup**: Always backup your `storage/app/public` directory

## 🎯 Default Login

- **Super Admin**: admin@sekolah.com / password
- **Admin Panel**: http://localhost:8000/admin
- **Public Gallery**: http://localhost:8000

---

**Need Help?** Check the logs in `storage/logs/laravel.log` for detailed error information.
