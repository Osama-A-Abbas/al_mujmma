<?php

namespace App\Http\Resources\Order;

use App\Http\Resources\OrderItem\OrderItemResource;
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
            'delivery_date' => $this->delivery_date,
            'total_amount' => $this->total_amount,
            'receiving_method' => $this->receiving_method,
            'retrieval_otp' => $this->retrieval_otp,
            'retrieval_otp_expires_at' => $this->retrieval_otp_expires_at,
            'is_collector_available' => $this->is_collector_available,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            //'order_items' => OrderItemResource::collection($this->whenLoaded('orderItems')),
            'order_items' => $this->orderItems->map(function ($item) {
                            return [
                                'order_item_id' => $item->id,
                                'product_item_id' => $item->product_item_id,
                                //'product_image_url' => $item->productItem->images->product_item_image,
                                'status_id' => $item->product_item_id,
                                'quantity' => $item->product_item_id,
                                'unit_price' => $item->product_item_id,
                                'total_price' => $item->product_item_id,
                            ];
                        }),
        ];

    }
}
