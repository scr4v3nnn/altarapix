<?php

namespace App\Notifications;

use App\Models\Photo;
use App\Models\User;
use Illuminate\Notifications\Notification;

class PhotoLiked extends Notification
{
    public function __construct(
        public User $actor,
        public Photo $photo,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'actor_id' => $this->actor->id,
            'photo_id' => $this->photo->id,
        ];
    }
}
