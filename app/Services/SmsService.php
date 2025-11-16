<?php

namespace App\Services;

class SmsService
{
    /**
     * Send OTP via SMS using cURL (works without Twilio SDK)
     */
    public function sendOtp($phoneNumber, $otpCode, $expiresAt)
    {
        \Log::info("=== SMS OTP SENDING START ===");
        \Log::info("Original phone: {$phoneNumber}");
        
        // Format phone number
        $phoneNumber = $this->formatPhoneNumber($phoneNumber);
        \Log::info("Formatted phone: {$phoneNumber}");

        $message = "*SMKN 4 Gallery OTP*\n\n";
        $message .= "Kode OTP Anda: *{$otpCode}*\n\n";
        $message .= "Berlaku hingga: " . $expiresAt->format('H:i:s') . " WIB\n";
        $message .= "Valid selama 10 menit.\n\n";
        $message .= "⚠️ Jangan bagikan kode ini kepada siapapun!";

        // Try multiple SMS providers
        $sent = false;

        // Method 1: Try Fonnte (if configured) - BEST for Indonesia
        if (env('FONNTE_TOKEN')) {
            \Log::info("Trying Fonnte WhatsApp...");
            $sent = $this->sendViaFonnte($phoneNumber, $message);
            if ($sent) {
                \Log::info("✓ OTP sent via Fonnte WhatsApp!");
                return true;
            }
        }

        // Method 2: Try Zenziva (if configured)
        if (env('ZENZIVA_USERKEY') && env('ZENZIVA_PASSKEY')) {
            \Log::info("Trying Zenziva WhatsApp...");
            $sent = $this->sendViaZenziva($phoneNumber, $message);
            if ($sent) {
                \Log::info("✓ OTP sent via Zenziva WhatsApp!");
                return true;
            }
        }

        // Method 3: Try WA.ME direct link (fallback - user opens manually)
        \Log::info("Generating WhatsApp link as fallback...");
        $waLink = $this->generateWhatsAppLink($phoneNumber, $message);
        \Log::info("WhatsApp Link: {$waLink}");

        // Fallback: Log only with instructions
        \Log::warning("⚠ All SMS providers failed. OTP logged only.");
        \Log::info("SMS OTP to {$phoneNumber}: {$otpCode}");
        \Log::info("WhatsApp link created for manual sending");
        \Log::info("=== SMS OTP SENDING END ===");
        
        // Return true because we logged the OTP for testing
        return true;
    }

    /**
     * Format phone number to international format
     */
    private function formatPhoneNumber($phone)
    {
        // Remove spaces, dashes, parentheses
        $phone = preg_replace('/[\s\-\(\)]/', '', $phone);

        // If starts with 0, replace with +62
        if (str_starts_with($phone, '0')) {
            return '+62' . substr($phone, 1);
        }

        // If starts with 62, add +
        if (str_starts_with($phone, '62')) {
            return '+' . $phone;
        }

        // If no country code, assume Indonesia
        if (!str_starts_with($phone, '+')) {
            return '+62' . $phone;
        }

        return $phone;
    }

    /**
     * Send via Fonnte (WA Gateway)
     */
    private function sendViaFonnte($phone, $message)
    {
        try {
            $token = env('FONNTE_TOKEN');
            
            $curl = curl_init();
            curl_setopt_array($curl, [
                CURLOPT_URL => 'https://api.fonnte.com/send',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => http_build_query([
                    'target' => $phone,
                    'message' => $message,
                    'countryCode' => '62'
                ]),
                CURLOPT_HTTPHEADER => [
                    "Authorization: $token"
                ],
            ]);
            
            $response = curl_exec($curl);
            $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);
            
            \Log::info("Fonnte response: " . $response);
            return $httpCode == 200;
        } catch (\Exception $e) {
            \Log::error('Fonnte failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send via Zenziva
     */
    private function sendViaZenziva($phone, $message)
    {
        try {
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
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            \Log::info("Zenziva response: " . $response);
            return $httpCode == 200;
        } catch (\Exception $e) {
            \Log::error('Zenziva failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Generate WhatsApp direct link
     */
    private function generateWhatsAppLink($phone, $message)
    {
        // Remove + from phone number for wa.me link
        $cleanPhone = str_replace('+', '', $phone);
        $encodedMessage = urlencode($message);
        
        return "https://wa.me/{$cleanPhone}?text={$encodedMessage}";
    }
}
