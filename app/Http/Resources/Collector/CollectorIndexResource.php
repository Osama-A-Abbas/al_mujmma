<?php

namespace App\Http\Resources\Collector;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CollectorIndexResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            //using the relationship 'user' to access the Collecotr's data in the users_table
            // *$this* : represents the current Collector Model.
            // ->user : represents the relationship between the Collector Model and the User Model
            // once you are there, you can access the data in the users_table
            'Collector_Info:' => [
                'collector_id' => $this->id,
                'date_of_birth' => $this->date_of_birth,
                'identification_number' => $this->identification_number,
                'identification_card_document' => $this->identification_card_document,
                'completed_orders' => $this->completed_orders,
                'canceled_orders' => $this->canceled_orders,
                'is_ready_to_collect' => $this->is_ready_to_collect,
            ],

            'belongs_to_user' => [
                'user_id' => $this->user->id,
                'name' => $this->user->name,
                'phone' => $this->user->phone,
                'email' => $this->user->email,
                'account_status' => $this->user->status->status_name, // this is an example of a relation usage, we accessed the status_name through the relation 'status' which is defined as a method in the User model
                'user_type_id' => $this->user->user_type_id,
            ]
        ];
    }
}
