<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\SmsService;

class TestSms extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:sms {phone} {--otp=123456}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test SMS sending to a phone number';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $phone = $this->argument('phone');
        $otp = $this->option('otp');
        
        $this->info("Testing SMS to: {$phone}");
        $this->info("OTP Code: {$otp}");
        $this->info("---");
        
        $smsService = new SmsService();
        
        try {
            $result = $smsService->sendOtp($phone, $otp, now()->addMinutes(10));
            
            if ($result) {
                $this->info("✓ SMS sent successfully!");
                $this->info("Check your phone: {$phone}");
            } else {
                $this->warn("⚠ SMS sending failed or logged only.");
                $this->info("Check storage/logs/laravel.log for details");
            }
        } catch (\Exception $e) {
            $this->error("✗ Error: " . $e->getMessage());
        }
        
        $this->info("---");
        $this->info("Check log: storage/logs/laravel.log");
    }
}
