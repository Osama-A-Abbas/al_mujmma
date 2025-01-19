<?php

namespace App\Http\Resources\Order;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'market_id' => $this->market_id,
            'status_id' => $this->status_id,
            // 'status' => new StatusResource($this->status), // Nested resource (if you want to include the status details)
            'address_id' => $this->address_id,
            'transaction_id' => $this->transaction_id,
            'payment_method_id' => $this->payment_method_id,
            'order_date' => $this->order_date,
            'total_amount' => $this->total_amount,
            'receiving_method' => $this->receiving_method,
            'retrieval_otp' => $this->retrieval_otp,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
