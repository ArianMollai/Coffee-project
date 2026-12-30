<?php

namespace App\Http\Requests\WalletTransaction;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class AdminDepositRequest extends FormRequest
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
            'amount' => ['required', 'string', 'regex:/^[0-9]{1,12}(\.[0-9]{1,3})?\z/', 'gt:0'],
            'reason' => ['required', 'string', 'in:deposit,order_payment,reservation_payment,order_refund,reservation_refund,manual_adjustment', 'min:5', 'max:255']
        ];
    }
}
