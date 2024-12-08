<?php

namespace App\Notifications;

use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PostActivityNotification extends Notification
{
    use Queueable;

    protected $post;
    protected $type; // 'like' or 'comment'

    /**
     * Create a new notification instance.
     */
    public function __construct(Post $post, $type)
    {
        $this->post = $post;
        $this->type = $type; // 'like' or 'comment'
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable)
    {
        return ['database']; // Store the notification in the database
    }

    /**
     * Get the array representation of the notification.
     */
    public function toDatabase($notifiable)
    {
        $data = [
            'post_id' => $this->post->id,
            'post_title' => $this->post->title,
            'action' => $this->type,
            'liked_by_id' => auth()->id(),
            'liked_by_name' => auth()->user()->name,
        ];
    
        return $data;
    }
}
