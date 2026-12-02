<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'regex:/^(\+62|62|0)[0-9]{8,13}$/'],
            'service_type' => ['required', Rule::in(array_keys(Order::SERVICES))],
            'dining_table_id' => ['nullable', 'required_if:service_type,dine_in', Rule::exists('dining_tables', 'id')->where('is_active', true)],
            'address' => ['nullable', 'required_if:service_type,delivery', 'string', 'max:500'],
            'note' => ['nullable', 'string', 'max:500'],
            'promo_code' => ['nullable', 'string', 'max:30'],
        ];
    }
}
