<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeleteProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => 'required|integer|exists:products,id',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required' => 'Thiếu mã sản phẩm cần xoá.',
            'id.integer' => 'Mã sản phẩm không hợp lệ.',
            'id.exists' => 'Sản phẩm không tồn tại.',
        ];
    }
}
