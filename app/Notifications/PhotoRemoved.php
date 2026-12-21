<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class PhotoRemoved extends Notification
{
    public function __construct(
        public ?string $registration,
        public string $reason,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'registration' => $this->registration,
            'reason' => $this->reason,
        ];
    }
}
