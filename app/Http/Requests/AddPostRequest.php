<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddPostRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'product_id' => 'required|integer|exists:products,id',
        ];
    }

    /**
     * Custom validation messages (Vietnamese)
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Tiêu đề bài viết không được để trống.',
            'title.string' => 'Tiêu đề bài viết phải là chuỗi ký tự.',
            'title.max' => 'Tiêu đề bài viết không được dài quá 255 ký tự.',

            'content.required' => 'Nội dung bài viết không được để trống.',
            'content.string' => 'Nội dung bài viết phải là chuỗi ký tự.',

            'product_id.required' => 'Sản phẩm không được để trống.',
            'product_id.integer' => 'ID sản phẩm phải là số nguyên.',
            'product_id.exists' => 'Sản phẩm được chọn không tồn tại.',
        ];
    }
}
