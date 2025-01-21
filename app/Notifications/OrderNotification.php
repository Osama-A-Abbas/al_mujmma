<?php

namespace App\Notifications;

use App\Models\OrderSystem\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class OrderNotification extends Notification
{
    use Queueable;

    private $order;

    /**
     * Create a new notification instance.
     *
     * @param \App\Models\OrderSystem\Order $order
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    /**
     * Determine the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail', 'database']; // You can also add 'broadcast' if you're using real-time notifications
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
            ->subject('Your Order has been Created')
            ->line('Thank you for your order!')
            ->line('Order ID: ' . $this->order->id)
            ->line('Total Amount: $' . $this->order->total_amount)
            ->line('Your order status is currently: ' . $this->order->status->name)
            ->line('We will notify you once your order is processed.')
            ->line('Thank you for shopping with us!');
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
            'order_id' => $this->order->id,
            'status' => $this->order->status->name,
            'total_amount' => $this->order->total_amount,
            'status_id' => $this->order->status_id,
            'description' => 'Your order has been successfully created.',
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
            'order_id' => $this->order->id,
            'status' => $this->order->status->name,
            'total_amount' => $this->order->total_amount,
        ];
    }
}
