<?php

namespace App\Notifications;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class CommentActivityNotification extends Notification
{
    use Queueable;

    protected $comment;
    protected $type;

    /**
     * Create a new notification instance.
     */
    public function __construct(Comment $comment, $type)
    {
        $this->comment = $comment;
        $this->type = $type;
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
        $data = [
            'comment_id' => $this->comment->id,
            'post_id' => $this->comment->post->id,
            'post_title' => $this->comment->post->title,
            'action' => $this->type,
        ];

        // Handling the 'comment-like' case
        if ($this->type == 'comment-like') {
            $data['liked_by_id'] = auth()->id();
            $data['liked_by_name'] = auth()->user()->name;
        }

        // Handling the 'comment' case
        if ($this->type == 'comment') {
            $data['commented_by_id'] = $this->comment->user->id;
            $data['commented_by_name'] = $this->comment->user->name;
        }

        return $data;
    }

}
