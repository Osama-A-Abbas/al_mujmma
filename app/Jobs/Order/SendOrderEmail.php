<?php

namespace App\Jobs\Order;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Notifications\OrderNotification;
use App\Models\OrderSystem\Order;

class SendOrderEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    
    protected $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }
    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->order->user->notify(new OrderNotification($this->order));
    }
}
