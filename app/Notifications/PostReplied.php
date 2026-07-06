<?php

namespace App\Notifications;

use App\Models\Post;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PostReplied extends Notification
{
    use Queueable;

    public function __construct(public User $replier, public Post $reply, public Post $originalPost) {}

    public function via(object $notifiable): array { return ['database']; }

    public function toArray(object $notifiable): array
    {
        return [
            'message'      => $this->replier->name . ' membalas postinganmu.',
            'replier_id'   => $this->replier->id,
            'replier_name' => $this->replier->name,
            'reply_id'     => $this->reply->id,
            'post_id'      => $this->originalPost->id,
        ];
    }
}
