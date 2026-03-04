<?php

namespace App\Http\Requests\Orders;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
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
     * @return array
     */
    public function rules()
    {
        return [
            'amount' => ['required', 'numeric', 'min:0.01'],
            'token' => ['nullable', 'string'],
            'payment_method_nonce' => ['nullable', 'string'],
        ];
    }

    /**
     * Configure the validator instance.
     *
     * @param \Illuminate\Validation\Validator $validator
     * @return void
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator): void {
            if (!$this->filled('token') && !$this->filled('payment_method_nonce')) {
                $validator->errors()->add('payment_method_nonce', 'Token o nonce di pagamento obbligatorio.');
            }
        });
    }
}
