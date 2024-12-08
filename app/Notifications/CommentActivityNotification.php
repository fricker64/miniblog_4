<?php

namespace App\Notifications;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class CommentActivityNotification extends Notification
{
    use Queueable;

    protected $comment;
    protected $action;

    /**
     * Create a new notification instance.
     */
    public function __construct(Comment $comment, $action)
    {
        $this->comment = $comment;
        $this->action = $action;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable)
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     */
    public function toDatabase($notifiable)
    {
        return [
            'comment_id' => $this->comment->id,
            'post_id' => $this->comment->post_id,
            'post_title' => $this->comment->post->title,
            'action' => $this->action,
            'liked_by_id' => auth()->id(), // Include the user ID
            'liked_by_name' => auth()->user()->name, // Include the user name
        ];
    }

}
