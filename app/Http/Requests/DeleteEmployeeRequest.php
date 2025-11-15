<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DeleteEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employees' => 'required|array|min:1',
            'employees.*.id' => [
                'required',
                'integer',
            ],
            'employees.*.role' => [
                'required',
                Rule::in(['manager', 'editor']),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'employees.required' => 'Danh sách nhân viên là bắt buộc',
            'employees.array' => 'Danh sách nhân viên phải là một mảng',
            'employees.min' => 'Phải có ít nhất 1 nhân viên để xóa',
            'employees.*.id.required' => 'ID nhân viên là bắt buộc',
            'employees.*.id.integer' => 'ID nhân viên phải là số nguyên',
            'employees.*.role.required' => 'Vai trò nhân viên là bắt buộc',
            'employees.*.role.string' => 'Vai trò phải là chuỗi ký tự',
            'employees.*.role.in' => 'Vai trò phải là editor hoặc manager',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if (!$this->has('employees')) {
                return;
            }

            foreach ($this->employees as $i => $employee) {
                if (!isset($employee['id'], $employee['role'])) {
                    continue;
                }

                if ($employee['role'] === 'manager') {
                    $exists = \DB::table('managers')->where('id', $employee['id'])->exists();
                    if (!$exists) {
                        $validator->errors()->add(
                            "employees.$i.id",
                            "ID {$employee['id']} không tồn tại trong bảng managers."
                        );
                    }
                }

                if ($employee['role'] === 'editor') {
                    $exists = \DB::table('editors')->where('id', $employee['id'])->exists();
                    if (!$exists) {
                        $validator->errors()->add(
                            "employees.$i.id",
                            "ID {$employee['id']} không tồn tại trong bảng editors."
                        );
                    }
                }
            }
        });
    }
}
