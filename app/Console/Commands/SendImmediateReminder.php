<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Reservation;
use App\Notifications\ReservationReminderNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SendImmediateReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reservations:send-immediate-reminder {--date= : Specific date to send reminders for}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send immediate reminder emails for reservations on a specific date';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $date = $this->option('date') ?: Carbon::tomorrow()->format('Y-m-d');
        
        $this->info('Sending reminders for reservations on: ' . $date);

        $reservations = Reservation::with(['customer', 'package'])
            ->where('event_date', $date)
            ->where('status', '!=', 'Cancelled')
            ->get();

        if ($reservations->isEmpty()) {
            $this->info('No reservations found for date: ' . $date);
            return 0;
        }

        $this->info('Found ' . $reservations->count() . ' reservation(s) to send reminders for.');

        $sentCount = 0;
        foreach ($reservations as $reservation) {
            try {
                // Use the new EmailService
                $emailService = new \App\Services\EmailService();
                
                $success = $emailService->sendReservationReminder($reservation);
                
                if ($success) {
                    $this->info('✅ Email sent for reservation #' . $reservation->id . ' - ' . $reservation->customer->customer_name);
                } else {
                    $this->warn('⚠️ Email failed but logged to database for reservation #' . $reservation->id . ' - ' . $reservation->customer->customer_name);
                }
                
                $sentCount++;
            } catch (\Exception $e) {
                $this->error('Failed to process reminder for reservation #' . $reservation->id . ': ' . $e->getMessage());
            }
        }

        $this->info('Successfully sent ' . $sentCount . ' reminder(s).');
        return 0;
    }
}
