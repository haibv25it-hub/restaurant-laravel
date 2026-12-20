<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReservationRequest extends FormRequest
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
            'reservation_date' => ['required', 'date', 'after_or_equal:today'],
            'reservation_time' => ['required', 'date_format:H:i'],
            'guests_count' => ['required', 'integer', 'min:1', 'max:30'],
            'area_preference' => ['required', Rule::in(['all', 'indoor', 'vip', 'outdoor'])],
            'table_id' => ['nullable', 'integer', 'exists:tables,id'],
            'note' => ['nullable', 'string', 'max:500'],
            'items' => ['nullable', 'array'],
            'items.*' => ['nullable', 'integer', 'min:0', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_name.required' => 'Vui lòng nhập họ tên.',
            'customer_phone.required' => 'Vui lòng nhập số điện thoại.',
            'reservation_date.after_or_equal' => 'Ngày đặt bàn không được nhỏ hơn hôm nay.',
            'reservation_time.date_format' => 'Giờ đặt bàn không hợp lệ (định dạng HH:MM).',
            'guests_count.min' => 'Số khách tối thiểu là 1.',
        ];
    }
}