<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRoleEmployeesRequest extends FormRequest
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
            'employees' => ['required', 'array', 'min:1'],
            'employees.*.id' => ['required', 'integer'],
            'employees.*.role' => ['required', 'string', Rule::in(['editor', 'manager'])],
        ];
    }

    /**
     * Custom validation to check if ID exists in opposite table based on new role
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $employees = $this->input('employees', []);
            
            foreach ($employees as $index => $employee) {
                if (isset($employee['id']) && isset($employee['role'])) {
                    // Nếu role mới là manager thì kiểm tra id có tồn tại trong bảng editors
                    // Nếu role mới là editor thì kiểm tra id có tồn tại trong bảng managers
                    $table = $employee['role'] === 'manager' ? 'editors' : 'managers';
                    
                    $exists = \DB::table($table)->where('id', $employee['id'])->exists();
                    
                    if (!$exists) {
                        $validator->errors()->add(
                            "employees.{$index}.id",
                            "ID {$employee['id']} không tồn tại trong bảng {$table}"
                        );
                    }
                }
            }
        });
    }
    
    public function messages(): array
    {
        return [
            'employees.required' => 'Danh sách nhân viên là bắt buộc',
            'employees.array' => 'Danh sách nhân viên phải là một mảng',
            'employees.min' => 'Phải có ít nhất 1 nhân viên để cập nhật',
            'employees.*.id.required' => 'ID nhân viên là bắt buộc',
            'employees.*.id.integer' => 'ID nhân viên phải là số nguyên',
            'employees.*.role.required' => 'Vai trò là bắt buộc',
            'employees.*.role.string' => 'Vai trò phải là chuỗi ký tự',
            'employees.*.role.in' => 'Vai trò phải là editor hoặc manager',
        ];
    }
}
