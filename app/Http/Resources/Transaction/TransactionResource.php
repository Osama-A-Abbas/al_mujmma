<?php

namespace App\Http\Resources\Transaction;

use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'transaction_type_id' => $this->transaction_type_id,
            'status_id' => $this->status_id,
            'amount' => $this->amount,
            'payment_method_id' => $this->payment_method_id,
            'transaction_date' => $this->transaction_date->format('Y-m-d H:i:s'),
            'description' => $this->description,
            'discount' => $this->discount,
            'order_id' => $this->order_id,
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
        ];
    }
}
