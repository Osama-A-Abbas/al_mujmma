<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class TransactionNotification extends Notification
{
    use Queueable;

    private $transaction;

    /**
     * Create a new notification instance.
     *
     * @param \App\Models\Transaction $transaction
     */
    public function __construct($transaction)
    {
        $this->transaction = $transaction;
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
        $subject = '';
        $message = '';

        switch ($this->transaction->transaction_type_id) {
            case 1: // Balance Added
                $subject = 'Balance Added Successfully';
                $message = "Your wallet balance has been updated successfully.\n"
                    . "Transaction Amount: $" . $this->transaction->amount;
                break;

            case 2: // Order Payment  // careful here @ny0y
                $subject = 'Order Payment Successful';
                $message = "Your order has been placed successfully.\n"
                    . "Order ID: " . $this->transaction->order_id . "\n"
                    . "Transaction Amount: $" . $this->transaction->amount;
                break;

            default:
                $subject = 'Transaction Created';
                $message = "A transaction has been created successfully.";
        }

        return (new MailMessage)
            ->subject($subject)
            ->line($message)
            ->line('User ID: ' . $this->transaction->user_id)
            ->line('Transaction Date: ' . $this->transaction->created_at->format('Y-m-d H:i:s'))
            ->line('Thank you for using our service!');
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
            'transaction_id' => $this->transaction->id,
            'user_id' => $this->transaction->user_id,
            'amount' => $this->transaction->amount,
            'transaction_type_id' => $this->transaction->transaction_type_id,
            'payment_method_id' => $this->transaction->payment_method_id,
            'transaction_date' => $this->transaction->created_at->format('Y-m-d H:i:s'),
            'status_id' => $this->transaction->status_id,
            'description' => $this->transaction->description ?? 'Your transaction has been updated.',
        ];
    }

    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'transaction_id' => $this->transaction->id,
            'user_id' => $this->transaction->user_id,
            'amount' => $this->transaction->amount,
            'transaction_type_id' => $this->transaction->transaction_type_id,
            'status' => $this->transaction->status_id,
        ];
    }
}
