# 📧 STEP BY STEP: Setup Email OTP (MASUK KE GMAIL BENERAN!)

## 🎯 Target: OTP code masuk ke Gmail inbox dengan pesan bahasa Inggris

---

## 🚀 PILIHAN 1: Gmail SMTP (10 menit)

### Step 1: Buat Google App Password

**Screenshot guide:**

1. **Buka:** https://myaccount.google.com/apppasswords
   
   > ⚠️ Kalau link error "This setting is not available":
   > - Aktifkan 2-Step Verification dulu
   > - Buka: https://myaccount.google.com/security
   > - Cari "2-Step Verification" → Klik "Get Started"
   > - Verifikasi dengan nomor HP
   > - Setelah aktif, kembali ke link di atas

2. **Login** dengan akun Gmail yang mau dipakai

3. **Di halaman App Passwords:**
   ```
   App name: [ketik "Laravel Mail"] 
   [Create]
   ```

4. **Muncul password 16 karakter:**
   ```
   abcd efgh ijkl mnop
   ```
   
   **COPY PASSWORD INI!** (tanpa spasi)
   ```
   abcdefghijklmnop
   ```

---

### Step 2: Edit File .env

1. **Buka file `.env`** di root project
   ```
   c:\xampp\htdocs\smkn-4-gallery\.env
   ```

2. **Cari baris** yang ada `MAIL_`:
   ```env
   MAIL_MAILER=log
   MAIL_HOST=127.0.0.1
   MAIL_PORT=2525
   MAIL_USERNAME=null
   MAIL_PASSWORD=null
   ...
   ```

3. **GANTI SEMUA** baris `MAIL_` dengan ini:
   ```env
   MAIL_MAILER=smtp
   MAIL_HOST=smtp.gmail.com
   MAIL_PORT=587
   MAIL_USERNAME=youremail@gmail.com
   MAIL_PASSWORD=abcdefghijklmnop
   MAIL_ENCRYPTION=tls
   MAIL_FROM_ADDRESS=youremail@gmail.com
   MAIL_FROM_NAME="SMKN 4 Gallery"
   ```

   **⚠️ GANTI:**
   - `youremail@gmail.com` → Email Gmail kamu
   - `abcdefghijklmnop` → App Password 16 karakter tadi (TANPA SPASI!)

4. **SAVE** file `.env` (Ctrl+S)

---

### Step 3: Clear Laravel Config

Buka terminal di folder project:

```bash
php artisan config:clear
php artisan cache:clear
```

Output:
```
Configuration cache cleared successfully.
Application cache cleared successfully.
```

---

### Step 4: Test Email

Jalankan command (ganti dengan email kamu):

```bash
php artisan test:email youremail@gmail.com
```

**Kalau BERHASIL:**
```
===================================
Testing OTP Email
===================================
To: youremail@gmail.com
OTP: 123456
-----------------------------------
Sending email...
✓ Email sent successfully!

Check your inbox: youremail@gmail.com
Also check SPAM folder if not found.

Current mail driver: smtp
===================================
```

**Kalau ERROR:**
```
✗ Failed to send email!
Error: Expected response code "250" but got code "535"
```
→ Password salah! Cek lagi App Password

---

### Step 5: Test Register & Cek Email

1. **Buka browser:** http://127.0.0.1:8000/login

2. **Klik tab "Register"**

3. **Isi form:**
   - Name: Test User
   - Username: testuser
   - Email: **youremail@gmail.com** (email yang tadi)
   - Phone: 08123456789 (optional)
   - Password: test123
   - Confirm Password: test123

4. **Klik "Register"**

5. **CEK EMAIL KAMU!**
   - Buka Gmail → Inbox
   - Cari email dari "SMKN 4 Gallery"
   - Subject: **"Your OTP Verification Code - SMKN 4 Gallery"**
   
   > ⚠️ Kalau tidak ada di Inbox, cek folder **SPAM/Junk**!

6. **Buka email**, akan ada:
   ```
   🔐 Email Verification
   
   Hello Test User,
   
   Thank you for registering at SMKN 4 Gallery.
   
   Your OTP Code
   
   123456
   
   ⏰ This code will expire at 12:50:00, 24 Oct 2025
   Valid for 10 minutes from the time it was sent.
   
   ⚠️ Security Notice:
   Never share this code with anyone.
   ```

7. **Copy kode 6 digit** (contoh: 123456)

8. **Balik ke browser**, paste kode di form OTP

9. **Klik "Verify"**

10. **DONE!** Account verified! ✅

---

## 🎉 PILIHAN 2: Mailtrap (LEBIH MUDAH!)

Kalau Gmail ribet, pakai Mailtrap:

### Step 1: Daftar Mailtrap

1. **Buka:** https://mailtrap.io
2. **Sign up FREE** (pakai Google/email)
3. **Verify email** (cek inbox)

### Step 2: Buat Inbox & Copy Credentials

1. **Setelah login**, klik "Inboxes"
2. **Klik "Add Inbox"**
3. **Nama inbox:** SMKN 4 Gallery
4. **Klik inbox** yang baru dibuat
5. **Tab "SMTP Settings"**
6. **Copy credentials:**
   ```
   Host: sandbox.smtp.mailtrap.io
   Port: 2525
   Username: abc123xyz
   Password: def456uvw
   ```

### Step 3: Edit .env

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=abc123xyz
MAIL_PASSWORD=def456uvw
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@smkn4gallery.com
MAIL_FROM_NAME="SMKN 4 Gallery"
```

### Step 4: Clear Config & Test

```bash
php artisan config:clear
php artisan test:email test@example.com
```

### Step 5: Register & Cek Mailtrap

1. Register user baru
2. **Buka dashboard Mailtrap** di browser
3. **Klik inbox** "SMKN 4 Gallery"
4. **Ada email baru!** dengan kode OTP
5. Copy kode, paste di form

**Kelebihan Mailtrap:**
- ✅ Tidak perlu App Password
- ✅ Tidak masuk spam
- ✅ Semua email terkumpul di dashboard
- ✅ Perfect untuk development

---

## 📋 Checklist

- [ ] Google App Password sudah dibuat (untuk Gmail)
- [ ] File .env sudah diedit
- [ ] MAIL_MAILER=smtp (bukan log!)
- [ ] Email & password sudah benar
- [ ] php artisan config:clear sudah dijalankan
- [ ] Test email berhasil
- [ ] Register user baru
- [ ] Email OTP masuk ke inbox/spam
- [ ] Kode OTP berhasil diverifikasi

---

## 🐛 Troubleshooting

### Email tidak masuk inbox?

**Solusi:**
1. Cek folder **SPAM/Junk** Gmail
2. Tunggu 1-2 menit (kadang delay)
3. Whitelist sender: klik "Not Spam" di Gmail
4. Cek log Laravel: `storage/logs/laravel.log`

### Error: "Expected response code 250 but got 535"

**Solusi:**
1. App Password SALAH!
2. Pastikan copy 16 karakter tanpa spasi
3. Buat ulang App Password baru
4. Pastikan email benar

### Error: "App password not available"

**Solusi:**
1. Aktifkan 2-Step Verification dulu
2. Link: https://myaccount.google.com/security
3. Setelah aktif, buat App Password

### Email masuk spam terus?

**Normal!** Untuk production:
1. Setup domain email sendiri
2. Konfigurasi SPF, DKIM records
3. Atau pakai service email profesional (SendGrid, Mailgun)

### Limit email Gmail?

Gmail limit: **500 email/hari**

Untuk production pakai:
- SendGrid (100 email/hari FREE)
- Mailgun (1000 email/bulan FREE)
- Amazon SES (62,000 email/bulan FREE)

---

## 📞 Bantuan

Kalau masih stuck:

1. ✅ Cek file: `SETUP_GMAIL_NOW.txt`
2. ✅ Cek log: `storage/logs/laravel.log`
3. ✅ Run: `php artisan test:email your@email.com`
4. ✅ Cek config: `php artisan config:show mail`

---

## 🎓 Video Tutorial

Coming soon! Untuk sekarang ikuti step by step di atas.

---

**SELAMAT! Email OTP sudah berfungsi! 🎉**
