# Setup SMS/WhatsApp OTP untuk SMKN 4 Gallery

## Cara Kerja Sistem OTP

Sistem OTP akan mencoba mengirim kode verifikasi melalui:
1. **Email** (selalu terkirim)
2. **WhatsApp** (jika dikonfigurasi)

## Pilihan 1: Fonnte (RECOMMENDED) ✅

Fonnte adalah gateway WhatsApp Indonesia yang mudah dan murah.

### Langkah Setup:
1. Daftar di https://fonnte.com
2. Beli paket minimal Rp 50.000 (dapat ~500 pesan)
3. Dapatkan token API dari dashboard
4. Tambahkan di file `.env`:

```env
FONNTE_TOKEN=your_fonnte_token_here
```

### Kelebihan:
- ✅ WhatsApp langsung (lebih dipercaya user)
- ✅ Murah (Rp 100-150/pesan)
- ✅ Setup mudah
- ✅ Dashboard untuk monitoring

---

## Pilihan 2: Zenziva

### Langkah Setup:
1. Daftar di https://console.zenziva.net
2. Verifikasi akun
3. Dapatkan userkey dan passkey
4. Tambahkan di file `.env`:

```env
ZENZIVA_USERKEY=your_zenziva_userkey
ZENZIVA_PASSKEY=your_zenziva_passkey
```

---

## Pilihan 3: Manual WhatsApp Link (FREE) 🆓

Jika tidak ada budget, sistem akan:
1. Generate OTP code
2. Log OTP di `storage/logs/laravel.log`
3. Generate WhatsApp link yang bisa dibuka manual

**Catatan:** Untuk testing/development saja!

---

## Cara Testing SMS Gateway

### Test via Command:
```bash
php artisan test:sms 08123456789
```

### Cek Log:
```bash
# Windows
type storage\logs\laravel.log | findstr "OTP"

# Linux/Mac
tail -f storage/logs/laravel.log | grep OTP
```

---

## Format Nomor HP yang Didukung

Sistem akan otomatis format nomor HP:

| Input | Output |
|-------|--------|
| `0812345678` | `+62812345678` |
| `62812345678` | `+62812345678` |
| `812345678` | `+62812345678` |
| `+62812345678` | `+62812345678` |

---

## Troubleshooting

### OTP tidak terkirim ke WhatsApp?
1. Pastikan token valid di `.env`
2. Pastikan saldo cukup (Fonnte/Zenziva)
3. Cek log: `storage/logs/laravel.log`
4. Test nomor valid (contoh: 08123456789)

### Lihat OTP di Log (Development):
Buka file `storage/logs/laravel.log` dan cari:
```
SMS OTP to +628xxxxx: 123456
```

### Clear Cache setelah update .env:
```bash
php artisan config:clear
php artisan cache:clear
```

---

## Untuk Production

**PENTING:** Hapus/komentari baris ini di `AuthController.php`:

```php
// Line ~93
'otp_for_testing' => $otpCode, // ← HAPUS INI!
```

Jangan expose OTP code di response JSON untuk keamanan!

---

## Rekomendasi

Untuk aplikasi production di Indonesia:

1. **Budget kecil:** Fonnte (Rp 50rb untuk mulai)
2. **Testing/Development:** Cek log file
3. **Budget lebih:** Zenziva + SMS gateway lain sebagai backup

---

## Support

Jika ada masalah:
1. Cek `storage/logs/laravel.log`
2. Pastikan `.env` sudah benar
3. Test dengan command: `php artisan test:sms [nomor]`
