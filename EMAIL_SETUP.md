# Setup Email OTP untuk SMKN 4 Gallery

## ⚠️ MASALAH SEKARANG

Email OTP **TIDAK TERKIRIM** ke inbox karena menggunakan driver `log`.
Email hanya masuk ke file `storage/logs/laravel.log`

---

## ✅ SOLUSI CEPAT (Development)

### Pilihan 1: Mailtrap (RECOMMENDED untuk Testing) 🎯

Mailtrap adalah fake SMTP server untuk testing email.

#### Langkah Setup:
1. **Daftar GRATIS** di: https://mailtrap.io
2. Buat inbox baru
3. Copy kredensial SMTP
4. Buka file `.env` dan ubah:

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@smkn4gallery.com
MAIL_FROM_NAME="SMKN 4 Gallery"
```

5. Clear config:
```bash
php artisan config:clear
php artisan cache:clear
```

6. Test email:
```bash
php artisan test:email your@email.com
```

7. Cek inbox di dashboard Mailtrap!

**Kelebihan Mailtrap:**
- ✅ 100% GRATIS untuk 100 email/bulan
- ✅ Tidak perlu email sungguhan
- ✅ Bisa lihat semua email di dashboard
- ✅ Perfect untuk development
- ✅ Tidak akan spam ke email orang

---

### Pilihan 2: Gmail SMTP (untuk Production)

⚠️ Harus setup App Password di Google Account!

#### Langkah Setup:
1. Login ke Google Account
2. Buka: https://myaccount.google.com/apppasswords
3. Create "App Password" untuk "Mail"
4. Copy password 16 karakter
5. Edit `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-gmail@gmail.com
MAIL_PASSWORD=your-16-char-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-gmail@gmail.com
MAIL_FROM_NAME="SMKN 4 Gallery"
```

**Catatan Gmail:**
- ⚠️ Limit 500 email/hari
- ⚠️ Harus pakai App Password (bukan password biasa)
- ⚠️ Bisa masuk spam folder

---

### Pilihan 3: Tampilkan OTP di Halaman (Temporary)

Untuk development cepat tanpa setup email:

**SUDAH AKTIF!** OTP code ditampilkan di:
1. Console browser (F12 → Console)
2. Response JSON saat register
3. Log file: `storage/logs/laravel.log`

Cari di response:
```json
{
  "otp_for_testing": "123456"
}
```

---

## 🧪 CARA TEST EMAIL

### Test Command:
```bash
php artisan make:command TestEmail
```

Saya akan buat command ini untuk Anda...

---

## 📧 FORMAT EMAIL OTP

Email yang dikirim berisi:
- ✅ Kode OTP 6 digit (bold dan besar)
- ✅ Waktu expire (10 menit)
- ✅ Warning keamanan
- ✅ Design modern dan profesional

---

## 🔍 DEBUGGING EMAIL

### Cek apakah email terkirim:
```bash
# Lihat log
type storage\logs\laravel.log | findstr "OTP"

# Atau buka file langsung
storage/logs/laravel.log
```

### Cek konfigurasi mail:
```bash
php artisan config:show mail
```

### Clear cache setelah ubah .env:
```bash
php artisan config:clear
php artisan cache:clear
```

---

## 🎯 REKOMENDASI

| Tahap | Email Service | Alasan |
|-------|---------------|--------|
| **Development** | Mailtrap | Gratis, mudah, tidak spam |
| **Staging** | Mailtrap | Testing di server |
| **Production** | SendGrid/Mailgun | Profesional, reliable |
| **Budget Minim** | Gmail SMTP | Gratis tapi limit 500/hari |

---

## ⚡ QUICK FIX UNTUK SEKARANG

**Pakai OTP dari Log atau Response JSON:**

1. Buka `storage/logs/laravel.log`
2. Cari baris: `OTP email sent to: user@email.com`
3. Di bawahnya ada: `OTP Code: 123456`
4. Copy kode 6 digit
5. Paste di form OTP

**ATAU**

1. Buka Browser Console (F12)
2. Saat register, lihat response
3. Ada field: `otp_for_testing: "123456"`
4. Copy dan paste

---

## 🚀 SETUP PRODUCTION EMAIL

Untuk production, JANGAN pakai Gmail! Gunakan:

### SendGrid (Recommended)
- ✅ 100 email/hari GRATIS
- ✅ Reliable dan cepat
- ✅ Good deliverability
- Signup: https://sendgrid.com

### Mailgun
- ✅ 1000 email/bulan GRATIS
- ✅ API mudah
- Signup: https://mailgun.com

### Amazon SES
- ✅ 62,000 email/bulan GRATIS
- ✅ Paling murah untuk volume tinggi
- ⚠️ Setup lebih ribet

---

## 📝 PRODUCTION CHECKLIST

Sebelum production:

- [ ] Hapus `'otp_for_testing'` dari response (security risk!)
- [ ] Setup email service production (SendGrid/Mailgun)
- [ ] Test kirim ke email sungguhan
- [ ] Cek spam score email
- [ ] Setup email domain (SPF, DKIM)
- [ ] Monitor email delivery rate

---

## ❓ TROUBLESHOOTING

### Email tidak masuk inbox?
1. Cek folder SPAM
2. Whitelist sender email
3. Cek log: `storage/logs/laravel.log`
4. Pastikan MAIL_MAILER=smtp (bukan 'log')

### Error: Connection refused?
1. Cek MAIL_HOST dan MAIL_PORT
2. Cek firewall
3. Test dengan: `telnet smtp.gmail.com 587`

### Email delay lama?
1. Pakai queue: `php artisan queue:work`
2. Atau kirim sync (lebih lambat tapi instant)

---

## 🎓 TUTORIAL VIDEO

Cara setup Mailtrap (5 menit):
1. Daftar di mailtrap.io
2. Copy SMTP credentials
3. Paste ke .env
4. Done!

---

Butuh bantuan? Check log file atau tanya di forum!
