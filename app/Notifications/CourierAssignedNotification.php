<?php

namespace App\Notifications;

use App\Models\Courier;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class CourierAssignedNotification extends Notification
{
    use Queueable;

    protected $courier;

    public function __construct(Courier $courier)
    {
        $this->courier = $courier;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('New Courier Assigned')
                    ->greeting('Hello ' . $notifiable->name . '!')
                    ->line('A new courier has been assigned to you.')
                    ->line('Sender: ' . $this->courier->sendername)
                    ->line('Receiver: ' . $this->courier->receivername)
                    ->line('Phone: ' . $this->courier->phoneno)
                    ->line('Address: ' . $this->courier->address)
                    ->line('Status: ' . $this->courier->status)
                    ->action('View Details', url('/admin/couriers/' . $this->courier->id))
                    ->line('Thank you!');
    }
}