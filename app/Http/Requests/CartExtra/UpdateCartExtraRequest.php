<?php

namespace App\Http\Requests\CartExtra;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCartExtraRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'quantity' => ['required', 'integer', 'min:1'],
            'extra_id' => ['missing'],
            'cart_id' => ['missing']
        ];
    }
}