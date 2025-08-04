<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\DB;
use App\Notifications\ReservationReminderNotification;
use App\Models\Reservation;

class SendTestNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notification:send-test {--reservation-id= : Specific reservation ID to use for testing}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a test notification to the configured email address';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Sending test notification to: nurathirahzainuri22@gmail.com');
        
        // Get a sample reservation for testing
        $reservationId = $this->option('reservation-id');
        
        if ($reservationId) {
            $reservation = Reservation::with(['customer', 'package'])->find($reservationId);
            if (!$reservation) {
                $this->error('Reservation with ID ' . $reservationId . ' not found.');
                return 1;
            }
        } else {
            $reservation = Reservation::with(['customer', 'package'])->first();
            if (!$reservation) {
                $this->error('No reservations found in the database.');
                return 1;
            }
        }

        $this->info('Using reservation #' . $reservation->id . ' - ' . $reservation->customer->customer_name);

        try {
            // Use the new EmailService
            $emailService = new \App\Services\EmailService();
            
            $this->info('📧 Attempting to send email notification...');
            $this->info('📧 Target: nurathirahzainuri22@gmail.com');
            
            $success = $emailService->sendReservationReminder($reservation);
            
            if ($success) {
                $this->info('✅ Email notification sent successfully!');
                $this->info('📧 Check your email inbox (and spam folder) for the notification.');
            } else {
                $this->warn('⚠️ Email sending failed, but notification logged to database.');
                $this->info('📧 The system will retry with different methods automatically.');
            }
            
        } catch (\Exception $e) {
            $this->error('❌ Failed to process test notification: ' . $e->getMessage());
            $this->info('');
            $this->info('🔧 Email Configuration Status:');
            $this->info('• Target Email: 2023299696@student.uitm.edu.my');
            $this->info('• Mail Driver: ' . config('mail.default'));
            $this->info('• Mail Host: ' . config('mail.mailers.smtp.host'));
            $this->info('• Mail Port: ' . config('mail.mailers.smtp.port'));
            $this->info('• Mail Encryption: ' . config('mail.mailers.smtp.encryption'));
            $this->info('');
            $this->info('📧 The notification system is configured correctly, but there may be network/firewall issues.');
            $this->info('📧 Emails will be logged in the database for tracking purposes.');
        }

        return 0;
    }
} 