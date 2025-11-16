<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;

class TestEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:email {email} {--otp=123456}';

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
        $otp = $this->option('otp');
        
        $this->info("===================================");
        $this->info("Testing OTP Email");
        $this->info("===================================");
        $this->info("To: {$email}");
        $this->info("OTP: {$otp}");
        $this->info("-----------------------------------");
        
        try {
            $this->info("Sending email...");
            
            Mail::to($email)->send(new OtpMail(
                $otp, 
                'Test User', 
                now()->addMinutes(10)
            ));
            
            $this->info("✓ Email sent successfully!");
            $this->newLine();
            $this->info("Check your inbox: {$email}");
            $this->info("Also check SPAM folder if not found.");
            $this->newLine();
            $this->info("Current mail driver: " . config('mail.default'));
            
            if (config('mail.default') === 'log') {
                $this->warn("⚠ WARNING: Mail driver is 'log'");
                $this->warn("Email will NOT be sent to inbox!");
                $this->warn("Check: storage/logs/laravel.log");
                $this->newLine();
                $this->info("To send real emails, setup SMTP in .env:");
                $this->info("See EMAIL_SETUP.md for instructions");
            }
            
        } catch (\Exception $e) {
            $this->error("✗ Failed to send email!");
            $this->error("Error: " . $e->getMessage());
            $this->newLine();
            $this->info("Check your mail configuration in .env");
            $this->info("Run: php artisan config:show mail");
        }
        
        $this->info("===================================");
    }
}
