<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;

class TestEmailCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:test {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test sending OTP email to specified address';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        // Generate test OTP
        $otpCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $otpExpiresAt = now()->addMinutes(10);
        
        $this->info("Sending test OTP email to: {$email}");
        $this->info("OTP Code: {$otpCode}");
        
        try {
            Mail::to($email)->send(new OtpMail($otpCode, 'Test User', $otpExpiresAt));
            $this->info("✅ Email sent successfully!");
            $this->info("Check your inbox at: {$email}");
            $this->info("OTP Code for verification: {$otpCode}");
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error("❌ Failed to send email!");
            $this->error("Error: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
