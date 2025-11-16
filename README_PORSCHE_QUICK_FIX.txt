═══════════════════════════════════════════════════════════════════════════
  🚗 PORSCHE TIDAK MUNCUL? IKUTI LANGKAH INI! (5 MENIT)
═══════════════════════════════════════════════════════════════════════════

MASALAH: Background sudah hitam tapi Porsche tidak muncul
PENYEBAB: Vite belum di-build (React code belum di-compile)

═══════════════════════════════════════════════════════════════════════════
  ✅ SOLUSI CEPAT (PILIH SALAH SATU)
═══════════════════════════════════════════════════════════════════════════

CARA 1: DOUBLE-CLICK FILE INI (TERMUDAH!)
------------------------------------------
1. Double-click file: BUILD_PORSCHE.bat
2. Tunggu hingga selesai (2-5 menit pertama kali)
3. Jika muncul "BUILD SUCCESSFUL!" → SELESAI!
4. Refresh browser dengan Ctrl+F5

CARA 2: MANUAL VIA COMMAND PROMPT
----------------------------------
1. Buka Command Prompt di folder project ini
2. Jalankan perintah:
   
   npm run build

3. Tunggu hingga selesai
4. Refresh browser dengan Ctrl+F5

CARA 3: TEST DULU TANPA BUILD (CEK MODEL GLB)
----------------------------------------------
1. Buka browser
2. Ketik: http://127.0.0.1:8000/test-porsche.html
3. Lihat apakah Porsche muncul
4. Jika muncul → Model GLB OK, tinggal build Vite
5. Jika tidak muncul → Model GLB bermasalah

═══════════════════════════════════════════════════════════════════════════
  ⚠️ JIKA "npm: command not found"
═══════════════════════════════════════════════════════════════════════════

Artinya Node.js belum terinstall atau belum masuk PATH.

SOLUSI:
1. Download Node.js dari: https://nodejs.org/
2. Install (pilih versi LTS - Long Term Support)
3. RESTART Command Prompt / PowerShell
4. Test dengan: node --version
5. Jika muncul versi (misal v20.x.x) → Berhasil!
6. Jalankan ulang: npm run build

═══════════════════════════════════════════════════════════════════════════
  📋 CHECKLIST SETELAH BUILD
═══════════════════════════════════════════════════════════════════════════

Setelah build berhasil, cek:

✓ Folder public/build/ ada (berisi file JS/CSS hasil compile)
✓ Background login page jadi HITAM (bukan gradient ungu)
✓ Ada Porsche 3D di sisi KIRI (atau kotak abu-abu jika model tidak ada)
✓ Ada cahaya headlights (biru/orange)
✓ Ada partikel mengambang
✓ Console browser (F12) tidak ada error merah

═══════════════════════════════════════════════════════════════════════════
  🐛 TROUBLESHOOTING
═══════════════════════════════════════════════════════════════════════════

PROBLEM: Build error "Cannot find module 'react'"
SOLUTION: Jalankan dulu: npm install

PROBLEM: Porsche tidak muncul setelah build
SOLUTION: 
  1. Hard refresh browser: Ctrl+Shift+R
  2. Cek Console (F12) ada error apa
  3. Cek folder public/build/ ada isinya atau tidak

PROBLEM: Model GLB tidak load (404 error)
SOLUTION:
  1. Cek file ada di: public/assets/models/porsche_911_gt3rs.glb
  2. Nama file harus PERSIS: porsche_911_gt3rs.glb (lowercase, underscore)
  3. Jika tidak ada → Download dari Sketchfab (format GLB)
  4. Atau biarkan (akan muncul kotak abu-abu sebagai fallback)

PROBLEM: Background hitam tapi tidak ada apapun
SOLUTION:
  1. Buka Console browser (F12)
  2. Screenshot error yang muncul
  3. Kemungkinan: JavaScript error atau React belum mount

═══════════════════════════════════════════════════════════════════════════
  📂 FILE PENTING
═══════════════════════════════════════════════════════════════════════════

BUILD_PORSCHE.bat          ← Double-click ini untuk build!
DEV_PORSCHE.bat            ← Double-click untuk dev mode (hot reload)
PANDUAN_PORSCHE.md         ← Panduan lengkap (Bahasa Indonesia)
check-porsche-setup.js     ← Validator (jalankan: node check-porsche-setup.js)

public/test-porsche.html   ← Test Three.js tanpa build Vite
public/assets/models/      ← Taruh file porsche_911_gt3rs.glb di sini

resources/js/porsche-ui.jsx           ← React/Three.js code
resources/views/auth/login.blade.php  ← Sudah dimodifikasi
vite.config.js                        ← Sudah ditambah React plugin

═══════════════════════════════════════════════════════════════════════════
  🎯 LANGKAH CEPAT (RINGKASAN)
═══════════════════════════════════════════════════════════════════════════

1. Double-click: BUILD_PORSCHE.bat
2. Tunggu hingga "BUILD SUCCESSFUL!"
3. Refresh browser: Ctrl+F5
4. Buka: http://127.0.0.1:8000/login
5. Lihat Porsche di sisi kiri!

Jika masih tidak muncul:
- Buka Console (F12)
- Screenshot error
- Cek PANDUAN_PORSCHE.md untuk troubleshooting detail

═══════════════════════════════════════════════════════════════════════════

🎉 Setelah build berhasil, Anda akan melihat:
   - Background hitam glossy
   - Porsche 3D di sisi kiri
   - Headlights menyala (biru/orange)
   - Partikel mengambang
   - Interaksi: klik 👁️ → headlights bergerak!

═══════════════════════════════════════════════════════════════════════════
