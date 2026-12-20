<?php

namespace App\Http\Requests\Frontend;

use App\Enums\OrderType;
use App\Enums\PaymentMethod;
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
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'customer_email' => ['nullable', 'email', 'max:150'],
            'order_type' => ['required', Rule::enum(OrderType::class)],
            'shipping_address' => ['required_if:order_type,delivery', 'nullable', 'string', 'max:255'],
            'table_id' => ['required_if:order_type,dine_in', 'nullable', 'exists:tables,id'],
            'payment_method' => ['required', Rule::enum(PaymentMethod::class)],
            'voucher_code' => ['nullable', 'string', 'max:30'],
            'note' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_name.required' => 'Vui lòng nhập họ tên người nhận.',
            'customer_phone.required' => 'Vui lòng nhập số điện thoại.',
            'shipping_address.required_if' => 'Vui lòng nhập địa chỉ giao hàng.',
            'table_id.required_if' => 'Vui lòng chọn bàn khi ăn tại bàn.',
        ];
    }
}