<?php

namespace App\Http\Requests\Admin;

use App\Food;
use Illuminate\Foundation\Http\FormRequest;

class UpdateFoodRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $user = $this->user();
        $food = $this->route('food');

        if ($user === null || !($food instanceof Food)) {
            return false;
        }

        return $food->restaurant !== null && (int) $food->restaurant->user_id === (int) $user->id;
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
            'restaurant_id' => ['nullable', 'integer', 'exists:restaurants,id'],
        ];
    }
}
