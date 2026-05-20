<?php

namespace App\Notifications;

use App\Models\Courier;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class StatusUpdatedNotification extends Notification
{
    use Queueable;

    protected $courier;
    protected $oldStatus;
    protected $newStatus;

    public function __construct(Courier $courier, $oldStatus, $newStatus)
    {
        $this->courier = $courier;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $oldStatus = ucfirst(str_replace('_', ' ', $this->oldStatus));
        $newStatus = ucfirst(str_replace('_', ' ', $this->newStatus));
        
        return (new MailMessage)
            ->subject('Courier Status Updated - #' . $this->courier->id)
            ->greeting('Hello ' . $this->courier->receivername . '!')
            ->line('Your courier status has been updated.')
            ->line('Old Status: ' . $oldStatus)
            ->line('New Status: ' . $newStatus)
            ->line('Sender: ' . $this->courier->sendername)
            ->line('Delivery Address: ' . $this->courier->address)
            ->line('Thank you for using our service!');
    }
}