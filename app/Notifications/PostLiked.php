<?php

namespace App\Notifications;

use App\Models\Post;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PostLiked extends Notification
{
    use Queueable;

    public function __construct(public User $liker, public Post $post) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'message'    => $this->liker->name . ' menyukai postinganmu.',
            'liker_id'   => $this->liker->id,
            'liker_name' => $this->liker->name,
            'post_id'    => $this->post->id,
            'post_excerpt' => $this->post->excerpt,
        ];
    }
}
