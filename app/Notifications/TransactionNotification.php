<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class TransactionNotification extends Notification
{
    use Queueable;

    private $transactionDetails;

    /**
     * Create a new notification instance.
     *
     * @param array $transactionDetails
     */
    public function __construct($transactionDetails)
    {
        $this->transactionDetails = $transactionDetails;
    }

    /**
     * Determine the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Transaction Update')
            ->line('Your transaction has been processed.')
            ->line('Transaction ID: ' . $this->transactionDetails['transaction_id'])
            ->line('Amount: ' . $this->transactionDetails['amount'])
            ->line('Status: ' . $this->transactionDetails['status'])
            ->action('View Transaction', url('/transactions/' . $this->transactionDetails['transaction_id']))
            ->line('Thank you for using our application!');
    }

    /**
     * Get the database representation of the notification.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toDatabase($notifiable)
    {
        return [
            'transaction_id' => $this->transactionDetails['transaction_id'],
            'amount' => $this->transactionDetails['amount'],
            'status' => $this->transactionDetails['status'],
            'message' => 'Your transaction has been updated.',
        ];
    }
}
