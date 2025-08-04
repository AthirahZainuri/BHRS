<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class EmailService
{
    protected $targetEmail = 'nurathirahzainuri22@gmail.com';
    protected $fromEmail = 'nurathirahzainuri22@gmail.com';
    protected $fromName = 'BHRS System';

    /**
     * Send email notification with multiple fallback methods
     */
    public function sendNotification($subject, $content, $notificationData = [])
    {
        $success = false;
        $error = null;

        // Method 1: Try Laravel Mail with current configuration
        try {
            Mail::raw($content, function($message) use ($subject) {
                $message->to($this->targetEmail)
                        ->subject($subject)
                        ->from($this->fromEmail, $this->fromName);
            });
            
            $success = true;
            Log::info('Email sent successfully via Laravel Mail', [
                'to' => $this->targetEmail,
                'subject' => $subject
            ]);
            
        } catch (\Exception $e) {
            $error = $e->getMessage();
            Log::warning('Laravel Mail failed', [
                'error' => $error,
                'to' => $this->targetEmail
            ]);
        }

        // Method 2: Try alternative SMTP configuration
        if (!$success) {
            try {
                $this->sendViaAlternativeSMTP($subject, $content);
                $success = true;
                Log::info('Email sent successfully via alternative SMTP', [
                    'to' => $this->targetEmail,
                    'subject' => $subject
                ]);
            } catch (\Exception $e) {
                Log::warning('Alternative SMTP failed', [
                    'error' => $e->getMessage(),
                    'to' => $this->targetEmail
                ]);
            }
        }

        // Method 3: Try using PHP's built-in mail function
        if (!$success) {
            try {
                $this->sendViaPHPMail($subject, $content);
                $success = true;
                Log::info('Email sent successfully via PHP mail', [
                    'to' => $this->targetEmail,
                    'subject' => $subject
                ]);
            } catch (\Exception $e) {
                Log::warning('PHP mail failed', [
                    'error' => $e->getMessage(),
                    'to' => $this->targetEmail
                ]);
            }
        }

        // Always log to database for tracking
        $this->logNotification($subject, $content, $notificationData, $success, $error);

        return $success;
    }

    /**
     * Send email using alternative SMTP configuration
     */
    protected function sendViaAlternativeSMTP($subject, $content)
    {
        // Try different SMTP configurations
        $configs = [
            [
                'host' => 'smtp.gmail.com',
                'port' => 587,
                'encryption' => 'tls'
            ],
            [
                'host' => 'smtp.gmail.com',
                'port' => 465,
                'encryption' => 'ssl'
            ],
            [
                'host' => 'smtp-mail.outlook.com',
                'port' => 587,
                'encryption' => 'tls'
            ]
        ];

        foreach ($configs as $config) {
            try {
                $transport = new \Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport(
                    $config['host'],
                    $config['port'],
                    $config['encryption'] === 'ssl'
                );
                
                $transport->setUsername(config('mail.mailers.smtp.username'));
                $transport->setPassword(config('mail.mailers.smtp.password'));
                
                $mailer = new \Illuminate\Mail\MailManager(app(), $transport);
                
                $mailer->raw($content, function($message) use ($subject) {
                    $message->to($this->targetEmail)
                            ->subject($subject)
                            ->from($this->fromEmail, $this->fromName);
                });
                
                return; // Success
                
            } catch (\Exception $e) {
                continue; // Try next configuration
            }
        }
        
        throw new \Exception('All SMTP configurations failed');
    }

    /**
     * Send email using PHP's built-in mail function
     */
    protected function sendViaPHPMail($subject, $content)
    {
        $headers = [
            'From: ' . $this->fromName . ' <' . $this->fromEmail . '>',
            'Reply-To: ' . $this->fromEmail,
            'X-Mailer: PHP/' . phpversion(),
            'Content-Type: text/plain; charset=UTF-8'
        ];

        $result = mail($this->targetEmail, $subject, $content, implode("\r\n", $headers));
        
        if (!$result) {
            throw new \Exception('PHP mail function failed');
        }
    }

    /**
     * Log notification to database
     */
    protected function logNotification($subject, $content, $notificationData, $success, $error)
    {
        try {
            DB::table('notifications')->insert([
                'id' => \Illuminate\Support\Str::uuid(),
                'type' => 'App\Services\EmailService',
                'notifiable_type' => 'App\Models\User',
                'notifiable_id' => 1,
                'data' => json_encode([
                    'subject' => $subject,
                    'content' => $content,
                    'notification_data' => $notificationData,
                    'email_status' => $success ? 'sent' : 'failed',
                    'email_error' => $error,
                    'target_email' => $this->targetEmail,
                    'sent_at' => now()->toISOString()
                ]),
                'read_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to log notification to database', [
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Send reservation reminder notification
     */
    public function sendReservationReminder($reservation)
    {
        $subject = 'BHRS - Reservation Reminder';
        $content = $this->formatReservationReminderContent($reservation);
        
        return $this->sendNotification($subject, $content, [
            'type' => 'reservation_reminder',
            'reservation_id' => $reservation->id,
            'customer_name' => $reservation->customer->customer_name ?? 'N/A',
            'package_name' => $reservation->package->package_name ?? 'N/A',
            'event_date' => $reservation->event_date
        ]);
    }

    /**
     * Send reservation confirmation notification
     */
    public function sendReservationConfirmation($reservation)
    {
        $subject = 'BHRS - New Reservation Confirmation';
        $content = $this->formatReservationConfirmationContent($reservation);
        
        return $this->sendNotification($subject, $content, [
            'type' => 'reservation_confirmation',
            'reservation_id' => $reservation->id,
            'customer_name' => $reservation->customer->customer_name ?? 'N/A',
            'package_name' => $reservation->package->package_name ?? 'N/A',
            'event_date' => $reservation->event_date
        ]);
    }

    /**
     * Format reservation reminder content
     */
    protected function formatReservationReminderContent($reservation)
    {
        $eventDate = \Carbon\Carbon::parse($reservation->event_date)->format('d/m/Y');
        $daysUntilEvent = \Carbon\Carbon::parse($reservation->event_date)->diffInDays(now());

        $content = "BHRS System - Reservation Reminder\n";
        $content .= "=====================================\n\n";
        $content .= "Hello!\n\n";
        $content .= "This is a reminder about your upcoming reservation.\n\n";
        $content .= "Reservation Details:\n";
        $content .= "• Customer: " . ($reservation->customer->customer_name ?? 'N/A') . "\n";
        $content .= "• Package: " . ($reservation->package->package_name ?? 'N/A') . "\n";
        $content .= "• Package Type: " . ($reservation->package->package_type ?? 'N/A') . "\n";
        $content .= "• Event Date: " . $eventDate . "\n";
        $content .= "• Time Slot: " . ($reservation->slot ?? 'N/A') . "\n";
        $content .= "• Start Time: " . ($reservation->event_start_time ?? 'N/A') . "\n";
        $content .= "• End Time: " . ($reservation->event_end_time ?? 'N/A') . "\n";
        $content .= "• Number of Guests: " . ($reservation->number_of_guests ?? 'N/A') . "\n";
        $content .= "• Status: " . ($reservation->status ?? 'N/A') . "\n";
        
        if ($reservation->notes) {
            $content .= "• Notes: " . $reservation->notes . "\n";
        }
        
        $content .= "\nYour event is scheduled in " . $daysUntilEvent . " days.\n";
        $content .= "Please ensure all preparations are in place.\n\n";
        $content .= "Thank you for choosing our services!\n\n";
        $content .= "Best regards,\nBHRS System";

        return $content;
    }

    /**
     * Format reservation confirmation content
     */
    protected function formatReservationConfirmationContent($reservation)
    {
        $eventDate = \Carbon\Carbon::parse($reservation->event_date)->format('d/m/Y');

        $content = "BHRS System - Reservation Confirmation\n";
        $content .= "========================================\n\n";
        $content .= "Reservation Confirmed!\n\n";
        $content .= "Your reservation has been successfully created.\n\n";
        $content .= "Reservation Details:\n";
        $content .= "• Reservation ID: #" . $reservation->id . "\n";
        $content .= "• Customer: " . ($reservation->customer->customer_name ?? 'N/A') . "\n";
        $content .= "• Phone: " . ($reservation->customer->phone_number ?? 'N/A') . "\n";
        $content .= "• Address: " . ($reservation->customer->address ?? 'Not provided') . "\n";
        $content .= "• Package: " . ($reservation->package->package_name ?? 'N/A') . "\n";
        $content .= "• Package Type: " . ($reservation->package->package_type ?? 'N/A') . "\n";
        $content .= "• Event Date: " . $eventDate . "\n";
        $content .= "• Time Slot: " . ($reservation->slot ?? 'N/A') . "\n";
        $content .= "• Start Time: " . ($reservation->event_start_time ?? 'N/A') . "\n";
        $content .= "• End Time: " . ($reservation->event_end_time ?? 'N/A') . "\n";
        $content .= "• Number of Guests: " . ($reservation->number_of_guests ?? 'N/A') . "\n";
        $content .= "• Status: " . ($reservation->status ?? 'N/A') . "\n";
        
        if ($reservation->notes) {
            $content .= "• Notes: " . $reservation->notes . "\n";
        }
        
        $content .= "\nPackage Details:\n";
        $content .= "• Capacity: " . ($reservation->package->pax ?? 'N/A') . " people\n";
        $content .= "• Description: " . ($reservation->package->product_description ?? 'N/A') . "\n\n";
        $content .= "A reminder will be sent 7 days before your event.\n\n";
        $content .= "Thank you for choosing our services!\n\n";
        $content .= "Best regards,\nBHRS System";

        return $content;
    }
} 