<?php

namespace App\Http\Requests\Order;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderRequest extends FormRequest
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
        $order = $this->route('order');
        $isDelivary = $order->order_type === "delivery";

        return [
            'user_id' => ['missing'],
            'created_by' => ['missing'],
            'order_type' => ['missing'],
            'reservation_id' => ['missing'],
            'delivery_address' => $isDelivary ? ['sometimes', 'required', 'string', 'min:10', 'max:100']: ['missing'],
            'postal_code' =>$isDelivary ? ['sometimes', 'required', 'string', 'regex:/^[0-9]{10}$/'] : ['missing'],
            'phone_number' => ['sometimes', 'required', 'string', 'regex:/^(09[0-9]{9}|\+989[0-9]{9})$/'],
            'status' => ['missing'],
            'total_amount' => ['missing'],
            'cancelled_by' => ['missing'],
            'cancel_reason' => ['missing'],
            'refund_percentage' => ['missing'],
            'refund_amount' => ['missing'],
            'cancelled_at' => ['missing']
        ];
    }
}
