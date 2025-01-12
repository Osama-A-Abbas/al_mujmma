<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public $message;
    public $subject;
    public $actionUrl;


    public function __construct($message, $subject, $actionUrl = null)
    {
        $this->subject = $subject;
        $this->message = $message;
        $this->actionUrl = $actionUrl ?? url('/account');;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->subject)
            ->line($this->message)
            ->action('View Your Account', $this->actionUrl);
    }
    
    public function toDatabase($notifiable)
    {
        return [
            'title' => $this->subject,
            'message' => $this->message,
            'action_url' => $this->actionUrl,
        ];
    }

}
