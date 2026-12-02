<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PosOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('cashier') ?? false;
    }

    public function rules(): array
    {
        return [
            'service_type' => ['required', Rule::in(['pickup', 'delivery'])],
            'note' => ['nullable', 'string', 'max:500'],
            'promo_code' => ['nullable', 'string', 'max:30'],
            'items' => ['required', 'array'],
            'items.*' => ['nullable', 'integer', 'min:0', 'max:99'],
            'amount_received' => ['required', 'integer', 'min:0', 'max:100000000'],
        ];
    }
}
