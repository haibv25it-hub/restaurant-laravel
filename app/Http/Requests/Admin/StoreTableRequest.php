<?php

namespace App\Http\Requests\Admin;

use App\Enums\TableStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTableRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $tableId = $this->route('table')?->id;

        return [
            'code' => ['required', 'string', 'max:20', 'unique:tables,code,' . $tableId],
            'name' => ['required', 'string', 'max:80'],
            'area' => ['required', Rule::in(['indoor', 'vip', 'outdoor'])],
            'capacity' => ['required', 'integer', 'min:1', 'max:50'],
            'status' => ['required', Rule::enum(TableStatus::class)],
            'note' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Vui lòng nhập mã bàn.',
            'code.unique' => 'Mã bàn đã tồn tại.',
            'name.required' => 'Vui lòng nhập tên bàn.',
            'area.in' => 'Khu vực bàn không hợp lệ.',
            'capacity.required' => 'Vui lòng nhập sức chứa.',
        ];
    }
}