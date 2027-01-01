<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

class CreateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            //'user_id' => ['missing'],

            'created_by' => ['missing'],

            'order_type' => [
                'required',
                'string',
                'in:dine in,take away,delivery'
            ],

            'reservation_id' => [
                'required_if:order_type,dine in',
                'missing_unless:order_type,dine in',
                'integer',
                'exists:reservation,id'
            ],

            'delivery_address' => [
                'required_if:order_type,delivery',
                'missing_unless:order_type,delivery',
                'string',
                'min:10',
                'max:100'
            ],

            'postal_code' => [
                'required_if:order_type,delivery',
                'missing_unless:order_type,delivery',
                'string',
                'regex:/^[0-9]{10}$/'
            ],

            'phone_number' => [
                'required',
                'string',
                'regex:/^(09[0-9]{9}|\+989[0-9]{9})$/'
            ],

            'status' => ['missing'],

            'total_amount' => ['missing'],

            'cancelled_by' => ['missing'],

            'cancel_reason' => ['missing'],

            'refund_percentage' => ['missing'],

            'refund_amount' => ['missing'],

            'cancelled_at' => ['missing'],

            'created_at' => ['missing'],

            'updated_at' => ['missing'],

            'payment_method' => ['required', 'string', 'in:wallet'],
            
            'paid_at' => ['missing'],

            'payment_expires_at' => ['missing']
        ];
    }
}