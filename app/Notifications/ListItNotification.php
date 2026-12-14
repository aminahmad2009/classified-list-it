<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ListItNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $kind,
        public string $title,
        public string $body,
        public array $data = [],
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject('ListIt - ' . $this->title)
            ->line($this->body);
        if (! empty($this->data['listing_id'])) {
            $mail->action('View listing', url('/listing/' . $this->data['listing_id']));
        } elseif (! empty($this->data['chat_id'])) {
            $mail->action('Open chat', url('/messages/' . $this->data['chat_id']));
        }
        return $mail;
    }

    public function toArray(object $notifiable): array
    {
        return array_merge([
            'kind' => $this->kind,
            'title' => $this->title,
            'body' => $this->body,
        ], $this->data);
    }
}
