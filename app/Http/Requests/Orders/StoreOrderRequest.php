<?php

namespace App\Http\Requests\Orders;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_surname' => ['required', 'string', 'max:100'],
            'customer_address' => ['required', 'string', 'max:150'],
            'customer_phone_number' => ['required', 'regex:/^([0-9\s\-\+\(\)]*)$/', 'min:10'],
            'customer_email' => ['required', 'string', 'email', 'max:255'],
            'total' => ['required', 'numeric', 'min:0'],
            'restaurant_id' => ['nullable', 'integer', 'exists:restaurants,id'],
            'restaurant_ids' => ['nullable', 'integer', 'exists:restaurants,id'],
            'food_ids' => ['required', 'array', 'min:1'],
            'food_ids.*' => ['integer', 'exists:foods,id'],
        ];
    }
}
