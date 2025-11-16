# 📱 SMS OTP Setup Guide

## ✅ Yang Sudah Dibuat

1. ✅ **SmsService.php** - Service untuk kirim SMS
2. ✅ **Twilio Integration** - Support Twilio SMS gateway
3. ✅ **Auto Format Phone** - Format nomor Indonesia otomatis (+62)
4. ✅ **Error Handling** - Graceful fallback jika gagal
5. ✅ **OTP Input Text Fix** - Text hitam dengan !important

## 🔧 Setup Twilio (International)

### 1. Enable PHP Zip Extension
Edit `C:\xampp\php\php.ini`:
```ini
extension=zip
```
Restart Apache.

### 2. Install Twilio SDK
```bash
composer require twilio/sdk
```

### 3. Get Twilio Credentials
1. Sign up: https://www.twilio.com/try-twilio
2. Get free trial credits ($15)
3. Copy: Account SID, Auth Token, Phone Number

### 4. Update `.env`
```env
TWILIO_SID=your_account_sid
TWILIO_TOKEN=your_auth_token
TWILIO_FROM=+1234567890
```

### 5. Test
```php
$smsService = new SmsService();
$smsService->sendOtp('081234567890', '123456', now()->addMinutes(10));
```

## 🇮🇩 Alternatif: SMS Gateway Indonesia

### Option 1: Zenziva
**Website:** https://www.zenziva.com/
**Harga:** Mulai Rp 100/SMS

```php
// app/Services/SmsService.php - Tambahkan method:
public function sendViaZenziva($phone, $message)
{
    $userkey = env('ZENZIVA_USERKEY');
    $passkey = env('ZENZIVA_PASSKEY');
    
    $url = 'https://console.zenziva.net/wareguler/api/sendWA/';
    $data = [
        'userkey' => $userkey,
        'passkey' => $passkey,
        'to' => $phone,
        'message' => $message
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    return $response;
}
```

### Option 2: WA Gateway (Fonnte)
**Website:** https://fonnte.com/
**Harga:** Mulai Rp 50/pesan

```php
public function sendViaFonnte($phone, $message)
{
    $token = env('FONNTE_TOKEN');
    
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://api.fonnte.com/send',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => array(
            'target' => $phone,
            'message' => $message,
            'countryCode' => '62'
        ),
        CURLOPT_HTTPHEADER => array(
            "Authorization: $token"
        ),
    ));
    
    $response = curl_exec($curl);
    curl_close($curl);
    
    return $response;
}
```

### Option 3: SMS Masking (Infobip)
**Website:** https://www.infobip.com/
**Fitur:** SMS dengan nama pengirim custom

## 📝 Update SmsService untuk Provider Lokal

```php
// app/Services/SmsService.php
public function sendOtp($phoneNumber, $otpCode, $expiresAt)
{
    $provider = env('SMS_PROVIDER', 'log'); // twilio, zenziva, fonnte, log
    
    $message = "Your SMKN 4 Gallery OTP: {$otpCode}\n";
    $message .= "Expires: " . $expiresAt->format('H:i:s') . "\n";
    $message .= "Valid 10 minutes. Never share!";
    
    switch ($provider) {
        case 'twilio':
            return $this->sendViaTwilio($phoneNumber, $message);
        case 'zenziva':
            return $this->sendViaZenziva($phoneNumber, $message);
        case 'fonnte':
            return $this->sendViaFonnte($phoneNumber, $message);
        default:
            \Log::info("SMS to {$phoneNumber}: {$otpCode}");
            return false;
    }
}
```

## 🔐 Security Best Practices

1. ✅ **Rate Limiting** - Max 3 SMS per 10 menit
2. ✅ **Phone Validation** - Validasi format nomor
3. ✅ **Cost Control** - Monitor penggunaan SMS
4. ✅ **Expiry Time** - OTP expire 10 menit
5. ✅ **Secure Storage** - Credentials di .env

## 💰 Estimasi Biaya

### Twilio (Trial)
- Free: $15 credit
- After: $0.0075/SMS (~Rp 120)

### Zenziva
- Reguler: Rp 100/SMS
- Masking: Rp 150/SMS

### Fonnte (WA)
- Reguler: Rp 50/pesan
- Unlimited: Rp 300k/bulan

## 🧪 Testing Mode

Saat development, OTP akan di-log di:
```
storage/logs/laravel.log
```

Format:
```
[2025-10-16 10:30:00] local.INFO: SMS OTP to 081234567890: 123456
```

## ✅ Current Status

- ✅ OTP Input text color: **FIXED** (black with !important)
- ✅ SMS Service: **CREATED**
- ✅ Twilio Integration: **READY** (need credentials)
- ⏳ Composer install: **PENDING** (need zip extension)
- 📝 Alternative: **USE LOCAL PROVIDER**

## 🚀 Quick Start (Development)

1. **Sementara**, OTP akan di-log saja
2. Cek `storage/logs/laravel.log` untuk OTP code
3. Input OTP dari log
4. Verify

## 🎯 Production Setup

1. Pilih provider (Zenziva/Fonnte recommended untuk Indonesia)
2. Daftar & get credentials
3. Update `.env`
4. Update `SmsService.php` dengan provider method
5. Test dengan nomor real
6. Deploy!

---

**Recommendation:** Gunakan **Fonnte** (WA Gateway) karena:
- ✅ Murah (Rp 50/pesan)
- ✅ Delivery rate tinggi
- ✅ Support Indonesia
- ✅ Easy setup
- ✅ Dashboard monitoring
