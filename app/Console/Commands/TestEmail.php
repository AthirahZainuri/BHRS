<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test email configuration by sending a test email';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing email configuration...');
        $this->info('Current mail driver: ' . config('mail.default'));
        $this->info('Mail host: ' . config('mail.mailers.smtp.host'));
        $this->info('Mail port: ' . config('mail.mailers.smtp.port'));

        try {
            Mail::raw('This is a test email from BHRS System. If you receive this, email configuration is working correctly!', function($message) {
                $message->to('2023299696@student.uitm.edu.my')
                        ->subject('BHRS System - Email Test')
                        ->from('2023299696@student.uitm.edu.my', 'BHRS System');
            });

            $this->info('✅ Test email sent successfully!');
            $this->info('Check your Gmail inbox (and spam folder) for the test email.');
            
        } catch (\Exception $e) {
            $this->error('❌ Failed to send test email: ' . $e->getMessage());
            $this->info('Error details: ' . $e->getTraceAsString());
            $this->info('');
            $this->info('🔧 Quick Fixes:');
            $this->info('1. Try using port 465 with SSL encryption');
            $this->info('2. Temporarily disable Windows Firewall');
            $this->info('3. Check antivirus software settings');
            $this->info('4. Refer to GMAIL_ALTERNATIVE_SETUP.md for detailed solutions');
        }

        return 0;
    }
}
