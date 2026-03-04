<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'customer_name' => $this->customer_name,
            'customer_surname' => $this->customer_surname,
            'customer_address' => $this->customer_address,
            'customer_phone_number' => $this->customer_phone_number,
            'customer_email' => $this->customer_email,
            'total' => $this->total,
            'restaurant_id' => $this->restaurant_id,
            'foods' => FoodResource::collection($this->whenLoaded('foods')),
            'restaurant' => new RestaurantResource($this->whenLoaded('restaurant')),
            'created_at' => optional($this->created_at)->toIso8601String(),
        ];
    }
}
