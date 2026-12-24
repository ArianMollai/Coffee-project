<?php

namespace App\Http\Requests\CartItem;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class AdminCreateCartItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:users,id'], 
            'price_id' => ['required', 'integer', 'exists:prices,id'],
            'quantity' => ['required', 'integer', 'min:1'],

            'extras' => [
                'sometimes',
                'array'
            ],

            'extras.*.extra_id' => [
                'required',
                'integer',
                'distinct',
                'exists:extras,id'
            ],

            'extras.*.quantity' => [
            'required',
            'integer',
            'min:1'
            ],
        ];
    }
}
