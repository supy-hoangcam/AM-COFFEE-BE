<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeletePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => 'required|integer|exists:posts,id',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required' => 'Thiếu mã bài viết cần xoá.',
            'id.integer' => 'Mã bài viết không hợp lệ.',
            'id.exists' => 'Bài viết không tồn tại.',
        ];
    }
}
