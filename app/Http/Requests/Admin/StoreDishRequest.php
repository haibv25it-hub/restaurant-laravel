<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreDishRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $dishId = $this->route('dish')?->id;

        return [
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:170', 'unique:dishes,slug,' . $dishId],
            'price' => ['required', 'integer', 'min:1000'],
            'sale_price' => ['nullable', 'integer', 'min:1000', 'lt:price'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_available' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Vui lòng chọn danh mục món ăn.',
            'category_id.exists' => 'Danh mục không hợp lệ.',
            'name.required' => 'Vui lòng nhập tên món ăn.',
            'price.required' => 'Vui lòng nhập giá bán.',
            'price.min' => 'Giá bán tối thiểu 1.000đ.',
            'sale_price.lt' => 'Giá khuyến mãi phải nhỏ hơn giá gốc.',
            'images.max' => 'Chỉ được tải lên tối đa 5 ảnh cho mỗi món.',
            'images.*.image' => 'Mỗi tệp tải lên phải là hình ảnh.',
            'images.*.max' => 'Mỗi ảnh tối đa 2MB.',
        ];
    }
}