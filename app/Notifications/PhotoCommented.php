<?php

namespace App\Notifications;

use App\Models\Comment;
use App\Models\Photo;
use App\Models\User;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class PhotoCommented extends Notification
{
    public function __construct(
        public User $actor,
        public Photo $photo,
        public Comment $comment,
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
            'excerpt' => Str::limit($this->comment->body, 120),
        ];
    }
}
