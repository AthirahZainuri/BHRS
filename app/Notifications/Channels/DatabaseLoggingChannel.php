<?php

namespace App\Notifications\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class DatabaseLoggingChannel
{
    /**
     * Send the given notification.
     *
     * @param  mixed  $notifiable
     * @param  \Illuminate\Notifications\Notification  $notification
     * @return void
     */
    public function send($notifiable, Notification $notification)
    {
        try {
            // Log the notification attempt
            Log::info('Email notification attempted', [
                'to' => '2023299696@student.uitm.edu.my',
                'type' => get_class($notification),
                'data' => $notification->toArray($notifiable)
            ]);

            // Store in database for tracking
            DB::table('notifications')->insert([
                'id' => \Illuminate\Support\Str::uuid(),
                'type' => get_class($notification),
                'notifiable_type' => 'App\Models\User',
                'notifiable_id' => 1, // Default user ID
                'data' => json_encode($notification->toArray($notifiable)),
                'read_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Attempt to send email
            try {
                \Illuminate\Support\Facades\Mail::raw(
                    $this->formatEmailContent($notification, $notifiable),
                    function($message) use ($notification) {
                        $message->to('2023299696@student.uitm.edu.my')
                                ->subject($this->getEmailSubject($notification))
                                ->from('2023299696@student.uitm.edu.my', 'BHRS System');
                    }
                );
                
                Log::info('Email sent successfully to 2023299696@student.uitm.edu.my');
                
            } catch (\Exception $e) {
                Log::warning('Email sending failed, but notification logged to database', [
                    'error' => $e->getMessage(),
                    'to' => '2023299696@student.uitm.edu.my'
                ]);
                
                // Update the notification record to indicate email failure
                DB::table('notifications')
                    ->where('type', get_class($notification))
                    ->where('created_at', now())
                    ->update([
                        'data' => json_encode(array_merge(
                            $notification->toArray($notifiable),
                            ['email_status' => 'failed', 'email_error' => $e->getMessage()]
                        ))
                    ]);
            }
            
        } catch (\Exception $e) {
            Log::error('Failed to process notification', [
                'error' => $e->getMessage(),
                'notification_type' => get_class($notification)
            ]);
        }
    }

    /**
     * Format the email content
     */
    private function formatEmailContent($notification, $notifiable)
    {
        $data = $notification->toArray($notifiable);
        
        $content = "BHRS System Notification\n";
        $content .= "========================\n\n";
        $content .= "Message: " . ($data['message'] ?? 'No message') . "\n\n";
        
        if (isset($data['reservation_id'])) {
            $content .= "Reservation ID: " . $data['reservation_id'] . "\n";
        }
        if (isset($data['customer_name'])) {
            $content .= "Customer: " . $data['customer_name'] . "\n";
        }
        if (isset($data['package_name'])) {
            $content .= "Package: " . $data['package_name'] . "\n";
        }
        if (isset($data['event_date'])) {
            $content .= "Event Date: " . $data['event_date'] . "\n";
        }
        
        $content .= "\nThis is an automated notification from the BHRS System.\n";
        $content .= "Please check the system for more details.";
        
        return $content;
    }

    /**
     * Get the email subject
     */
    private function getEmailSubject($notification)
    {
        if ($notification instanceof \App\Notifications\ReservationReminderNotification) {
            return 'BHRS - Reservation Reminder';
        } elseif ($notification instanceof \App\Notifications\ReservationDetailsNotification) {
            return 'BHRS - New Reservation Confirmation';
        }
        
        return 'BHRS System Notification';
    }
} 