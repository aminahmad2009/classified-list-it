<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewMessageNotification extends Notification
{
    use Queueable;

    public function __construct(public string $listingTitle, public string $senderName)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'listing_title' => $this->listingTitle,
            'sender_name' => $this->senderName,
            'message' => $this->senderName . ' messaged you about ' . $this->listingTitle,
        ];
    }
}
