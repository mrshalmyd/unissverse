<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class UserFollowed extends Notification
{
    use Queueable;

    public function __construct(public User $follower) {}

    public function via(object $notifiable): array { return ['database']; }

    public function toArray(object $notifiable): array
    {
        return [
            'message'       => $this->follower->name . ' mulai mengikutimu.',
            'follower_id'   => $this->follower->id,
            'follower_name' => $this->follower->name,
            'follower_username' => $this->follower->username,
        ];
    }
}
