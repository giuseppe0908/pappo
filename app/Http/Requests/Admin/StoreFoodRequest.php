<?php

namespace App\Http\Requests\Admin;

use App\Restaurant;
use Illuminate\Foundation\Http\FormRequest;

class StoreFoodRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $user = $this->user();
        $restaurantId = (int) $this->input('restaurant_id');

        if ($user === null || $restaurantId <= 0) {
            return false;
        }

        return Restaurant::query()
            ->where('id', $restaurantId)
            ->where('user_id', $user->id)
            ->exists();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'ingredients' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'available' => ['required', 'boolean'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'restaurant_id' => ['required', 'integer', 'exists:restaurants,id'],
        ];
    }
}
