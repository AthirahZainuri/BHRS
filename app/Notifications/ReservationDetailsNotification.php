<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Reservation;

class ReservationDetailsNotification extends Notification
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

        return (new MailMessage)
            ->subject('New Reservation Confirmation - ' . $this->reservation->package->package_name)
            ->greeting('Reservation Confirmed!')
            ->line('Your reservation has been successfully created.')
            ->line('**Reservation Details:**')
            ->line('• **Reservation ID:** #' . $this->reservation->id)
            ->line('• **Customer:** ' . $this->reservation->customer->customer_name)
            ->line('• **Phone:** ' . $this->reservation->customer->phone_number)
            ->line('• **Address:** ' . ($this->reservation->customer->address ?: 'Not provided'))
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
            ->line('**Package Details:**')
            ->line('• **Capacity:** ' . $this->reservation->package->pax . ' people')
            ->line('• **Description:** ' . $this->reservation->package->product_description)
            ->action('View Reservation', url('/reservation'))
            ->line('A reminder will be sent 7 days before your event.')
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
            'message' => 'New reservation created for ' . \Carbon\Carbon::parse($this->reservation->event_date)->format('d/m/Y'),
        ];
    }
}
