@echo off
echo ========================================
echo SMKN 4 GALLERY - NGROK SETUP
echo ========================================
echo.
echo Untuk testing share feature dengan preview foto di WhatsApp,
echo kamu perlu menggunakan ngrok karena WhatsApp tidak bisa
echo akses localhost (127.0.0.1:8000)
echo.
echo ========================================
echo LANGKAH-LANGKAH:
echo ========================================
echo.
echo 1. Download ngrok dari: https://ngrok.com/download
echo 2. Extract ngrok.exe ke folder ini atau folder lain
echo 3. Jalankan ngrok dengan command:
echo.
echo    ngrok http 8000
echo.
echo 4. Copy URL yang muncul (contoh: https://xxxx.ngrok-free.app)
echo 5. Edit file .env dan ganti APP_URL:
echo.
echo    APP_URL=https://xxxx.ngrok-free.app
echo.
echo 6. Jalankan command:
echo.
echo    php artisan config:clear
echo    php artisan serve
echo.
echo 7. Sekarang test share di WhatsApp, link akan:
echo    - Clickable (biru)
echo    - Ada preview foto
echo    - Auto-open popup saat diklik
echo.
echo ========================================
echo CATATAN:
echo ========================================
echo.
echo - Ngrok URL berubah setiap restart (gratis)
echo - Untuk production, deploy ke hosting
echo - Open Graph meta tags sudah terpasang!
echo.
pause
