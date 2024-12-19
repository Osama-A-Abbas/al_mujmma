<?php

namespace App\Http\Resources\Market;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IndexMarketResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        return [
            //using the relationship 'user' to access the Markets's data in the users_table
            // *$this* : represents the current Collector Model.
            // ->user : represents the relationship between the Market Model and the User Model
            // once you are there, you can access the data in the users_table
            'market_info' => [
                'market_id' => $this->id,
                'market_name' => $this->market_name,
                'market_branch' => $this->market_branch,
                'number_of_collectors' => $this->number_of_collectors,
                'commercial_register_number' => $this->commercial_register_number,
                'commercial_register_document' => $this->commercial_register_document,
                'market_logo' => $this->market_logo,
                'is_ready_to_receive_orders' => $this->is_ready_to_receive_orders,
            ],
            'belongs_to_user:' => [
                'user_id' => $this->user->id,
                'name' => $this->user->name,
                'phone' => $this->user->phone,
                'email' => $this->user->email,
                'account_status' => $this->user->status->status_name, // this is an example of a relation usage, we accessed the status_name through the relation 'status' which is defined as a method in the User model
                'user_type_id' => $this->user->user_type_id,
            ],
        ];
    }
}
