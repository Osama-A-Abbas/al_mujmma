<?php

namespace App\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserIndexResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */

    //Resource: type of class that returns the model data in the format you want
        // باختصار تحدد كيف تبغى شكل الداتا الي يرجع

    public function toArray(Request $request): array
    {
        return [
            'user_id'=>$this->user_id,
            'name'=>$this->name,
            'phone'=>$this->phone,
            'email'=>$this->email,
            'account_status'=>$this->status->status_name, // this is an example of a relation usage, we accessed the status_name through the relation 'status' which is defined as a method in the User model
            'user_type_id'=>$this->user_type_id,
            //'card_number' => CardNumberResource::collection($this->cardInfoThrough),
        ];
    }
}
