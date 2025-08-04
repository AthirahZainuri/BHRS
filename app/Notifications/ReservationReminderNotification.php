<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Reservation;

class ReservationReminderNotification extends Notification
{
    use Queueable;

    protected $reservation;

    /**
     * Create a new notification instance.
     */
    public function __construct(Reservation $reservation)
    {
        $this->reservation = $reservation;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $eventDate = \Carbon\Carbon::parse($this->reservation->event_date)->format('d/m/Y');
        $daysUntilEvent = \Carbon\Carbon::parse($this->reservation->event_date)->diffInDays(now());

        return (new MailMessage)
            ->subject('Reservation Reminder - ' . $this->reservation->package->package_name)
            ->greeting('Hello!')
            ->line('This is a reminder about your upcoming reservation.')
            ->line('**Reservation Details:**')
            ->line('• **Customer:** ' . $this->reservation->customer->customer_name)
            ->line('• **Package:** ' . $this->reservation->package->package_name)
            ->line('• **Package Type:** ' . $this->reservation->package->package_type)
            ->line('• **Event Date:** ' . $eventDate)
            ->line('• **Time Slot:** ' . $this->reservation->slot)
            ->line('• **Start Time:** ' . $this->reservation->event_start_time)
            ->line('• **End Time:** ' . $this->reservation->event_end_time)
            ->line('• **Number of Guests:** ' . $this->reservation->number_of_guests)
            ->line('• **Status:** ' . $this->reservation->status)
            ->when($this->reservation->notes, function ($message) {
                return $message->line('• **Notes:** ' . $this->reservation->notes);
            })
            ->line('Your event is scheduled in **' . $daysUntilEvent . ' days**.')
            ->line('Please ensure all preparations are in place.')
            ->action('View Reservation Details', url('/reservation'))
            ->line('Thank you for choosing our services!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'reservation_id' => $this->reservation->id,
            'customer_name' => $this->reservation->customer->customer_name,
            'package_name' => $this->reservation->package->package_name,
            'event_date' => $this->reservation->event_date,
            'message' => 'Reminder for reservation on ' . \Carbon\Carbon::parse($this->reservation->event_date)->format('d/m/Y'),
        ];
    }
}
