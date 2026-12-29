<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NotificationBuy extends Notification
{
    use Queueable;
    private $UserName;
    private $Massage;
    /**
     * Create a new notification instance.
     */
    public function __construct($UserName, $Massage)
    {
        $this->UserName = $UserName;
        $this->Massage = $Massage;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'UserName' => $this->UserName,
            'Massage' => $this->Massage,
        ];
    }
}
