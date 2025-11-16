# 🚗 Panduan Lengkap Porsche 3D UI

## ⚠️ MASALAH: Porsche Tidak Muncul?

Jika Porsche tidak muncul di halaman login, ikuti langkah-langkah berikut:

---

## 🔧 Langkah 1: Build Assets (WAJIB!)

### Cara Termudah:
1. **Double-click file `BUILD_PORSCHE.bat`** di folder project
2. Tunggu hingga selesai (akan install dependencies + build)
3. Jika sukses, akan muncul pesan "BUILD SUCCESSFUL!"

### Cara Manual (jika .bat tidak jalan):
Buka **Command Prompt** atau **PowerShell** di folder project, lalu jalankan:

```bash
# 1. Install dependencies (hanya sekali)
npm install react react-dom @vitejs/plugin-react three @react-three/fiber @react-three/drei framer-motion

# 2. Build assets
npm run build
```

### Jika "npm: command not found":
- **Node.js belum terinstall!**
- Download dari: https://nodejs.org/ (pilih versi LTS)
- Install, lalu **restart Command Prompt/PowerShell**
- Jalankan ulang perintah di atas

---

## 🔧 Langkah 2: Cek File GLB Model

Pastikan file Porsche ada di lokasi yang benar:
```
public/assets/models/porsche_911_gt3rs.glb
```

**Jika file tidak ada:**
- Download model Porsche 911 GT3 RS dari Sketchfab (format GLB)
- Simpan dengan nama **persis**: `porsche_911_gt3rs.glb`
- Taruh di folder `public/assets/models/`

**Jika tidak punya model:**
- Tidak masalah! Code sudah ada fallback (kotak abu-abu)
- Semua interaksi tetap berfungsi

---

## 🔧 Langkah 3: Refresh Browser

1. Buka halaman login: `http://127.0.0.1:8000/login`
2. **Hard refresh**: Tekan `Ctrl + Shift + R` atau `Ctrl + F5`
3. Buka **Developer Tools**: Tekan `F12`
4. Lihat tab **Console** - cek ada error merah atau tidak

---

## 🐛 Troubleshooting Errors

### Error: "Failed to load module"
**Penyebab**: Vite belum di-build
**Solusi**: Jalankan `BUILD_PORSCHE.bat` atau `npm run build`

### Error: "Cannot find module 'react'"
**Penyebab**: Dependencies belum terinstall
**Solusi**: Jalankan `npm install` dulu

### Error: "404 Not Found: porsche_911_gt3rs.glb"
**Penyebab**: File model tidak ada
**Solusi**: 
- Download model GLB dari Sketchfab
- Atau biarkan (akan muncul kotak abu-abu sebagai fallback)

### Porsche muncul tapi tidak bergerak
**Penyebab**: JavaScript error
**Solusi**: 
- Buka Console (F12)
- Screenshot error yang muncul
- Cek apakah semua dependencies terinstall

### Background hitam tapi tidak ada Porsche
**Penyebab**: React belum mount atau Three.js error
**Solusi**:
- Cek Console untuk error
- Pastikan `data-page="login"` ada di tag `<body>`
- Pastikan `<div id="porsche-scene-root"></div>` ada di HTML

---

## ✅ Cara Cek Instalasi Berhasil

Jalankan script validasi:
```bash
node check-porsche-setup.js
```

Harus muncul:
```
✅ package.json has React
✅ package.json has Three.js
✅ package.json has React Three Fiber
✅ vite.config.js has React plugin
✅ resources/js/porsche-ui.jsx exists
✅ login.blade.php has data-page attribute
```

---

## 🎨 Yang Harus Terlihat Setelah Berhasil

### Halaman Login:
- Background **hitam glossy** (bukan gradient ungu lagi)
- Porsche 3D di **sisi kiri**
- Headlights **menyala** (cahaya biru/orange)
- **Partikel** mengambang di background
- **Bintang** di latar belakang
- **Sparks** mengalir ke tombol "Register Now"

### Interaksi:
1. **Klik tombol 👁️** di password → Headlights menoleh ke input
2. **Klik lagi** → Headlights menoleh ke arah lain
3. **Hover "Register Now"** → Headlights berkedip
4. **Klik "Register Now"** → Mobil meluncur ke kanan dengan motion blur!

---

## 🚀 Mode Development (Hot Reload)

Jika ingin edit code dan langsung lihat perubahan:

1. **Double-click `DEV_PORSCHE.bat`**
2. Atau jalankan: `npm run dev`
3. **Jangan tutup terminal!** Biarkan tetap berjalan
4. Setiap kali edit `porsche-ui.jsx`, browser auto-reload

---

## 📂 File-File Penting

```
resources/
  └── js/
      └── porsche-ui.jsx          ← React/Three.js code (370+ baris)
  └── views/
      └── auth/
          ├── login.blade.php     ← Sudah dimodifikasi
          └── register.blade.php  ← Sudah dimodifikasi

public/
  └── assets/
      └── models/
          └── porsche_911_gt3rs.glb  ← Taruh file GLB di sini

vite.config.js                    ← Sudah ditambah React plugin
package.json                      ← Dependencies list

BUILD_PORSCHE.bat                 ← Script build (double-click ini!)
DEV_PORSCHE.bat                   ← Script dev mode
check-porsche-setup.js            ← Validator
```

---

## 🎯 Checklist Debugging

Jika Porsche tidak muncul, cek satu per satu:

- [ ] Node.js sudah terinstall? (`node --version`)
- [ ] npm sudah terinstall? (`npm --version`)
- [ ] Dependencies sudah terinstall? (folder `node_modules` ada?)
- [ ] Vite sudah di-build? (folder `public/build` ada?)
- [ ] File GLB ada di `public/assets/models/porsche_911_gt3rs.glb`?
- [ ] Browser sudah di-refresh dengan `Ctrl+F5`?
- [ ] Console browser tidak ada error merah?
- [ ] Background sudah hitam (bukan gradient ungu)?
- [ ] Tag `<body data-page="login">` ada?
- [ ] Tag `<div id="porsche-scene-root"></div>` ada?

---

## 💡 Tips

### Jika Build Lambat:
- Pertama kali build bisa 2-5 menit (download dependencies)
- Build berikutnya lebih cepat (30 detik - 1 menit)

### Jika Model GLB Terlalu Besar:
- Compress dengan: https://gltf.report/
- Target size: < 10 MB untuk performa optimal

### Jika Ingin Ganti Warna Headlights:
Edit `resources/js/porsche-ui.jsx` baris ~188-189:
```javascript
<Headlight color={'#6cf'} />  // Ganti #6cf dengan warna lain
<Headlight color={'#f80'} />  // Ganti #f80 dengan warna lain
```

---

## 📞 Bantuan Lebih Lanjut

Jika masih bermasalah:
1. Screenshot halaman login
2. Screenshot Console browser (F12 → Console tab)
3. Jalankan `node check-porsche-setup.js` dan screenshot hasilnya
4. Cek apakah folder `public/build` ada setelah build

---

**Selamat mencoba! 🏎️✨**
