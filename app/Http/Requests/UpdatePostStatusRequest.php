<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePostStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => 'required|integer|exists:posts,id',
            'status' => 'required|in:posted,pending',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required' => 'Thiếu mã bài viết.',
            'id.integer' => 'Mã bài viết không hợp lệ.',
            'id.exists' => 'Bài viết không tồn tại.',
            'status.required' => 'Thiếu trạng thái.',
            'status.in' => 'Trạng thái không hợp lệ.',
        ];
    }
}
