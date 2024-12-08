<?php

namespace App\Notifications;

use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class PostActivityNotification extends Notification
{
    use Queueable;

    protected $post;
    protected $type;

    public function __construct(Post $post, $type)
    {
        $this->post = $post;
        $this->type = $type;  // 'like' or 'comment'
    }

    public function via($notifiable)
    {
        return ['database'];  // Store the notification in the database
    }

    public function toDatabase($notifiable)
    {
        return new DatabaseMessage([
            'post_id' => $this->post->id,
            'post_title' => $this->post->title,
            'type' => $this->type,
        ]);
    }
}
