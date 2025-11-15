<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Helpers\Common;
use App\Http\Requests\AddEmployeeRequest;
use App\Http\Requests\DeleteEmployeeRequest;
use App\Http\Requests\UpdateRoleEmployeesRequest;
use App\Services\Admin\UserService;

class UserController extends Controller
{
    public function __construct(
        protected UserService $userService
    ) {
        $this->middleware('auth:admin');
    }

    public function getAllEmployees()
    {
        try {
            $employees = $this->userService->getAllEmployees();
            return Common::successResponse('Get all employees successfully', $employees);
        } catch (\Exception $e) {
            return Common::errorResponse('Failed to get employees: ' . $e->getMessage(), 500);
        }
    }

    public function addEmployee(AddEmployeeRequest $request)
    {
        try {
            $request = $request->validated();
            $result = $this->userService->addEmployee($request);
            if (!$result) {
                return Common::errorResponse('Failed to add employee', 500);
            }
            return Common::successResponse('Add employee successfully', []);
        } catch (\Exception $e) {
            return Common::errorResponse('Failed to add employee: ' . $e->getMessage(), 500);
        }
    }

    public function deleteEmployees(DeleteEmployeeRequest $request)
    {
        try {
            $payload = $request->validated();
            $employees = $payload['employees'] ?? [];

            if (empty($employees)) {
                return Common::errorResponse('Không có nhân viên nào được gửi để xóa', 422);
            }

            $result = $this->userService->deleteEmployees($employees);
            if (!$result) {
                return Common::errorResponse('Failed to delete employee', 500);
            }
            return Common::successResponse('Delete employee successfully', []);
        } catch (\Exception $e) {
            return Common::errorResponse('Failed to delete employee: ' . $e->getMessage(), 500);
        }
    }

    public function updateRoleEmployees(UpdateRoleEmployeesRequest $request)
    {
        try {
            $request = $request->validated();
            $employees = $request['employees'] ?? [];
            $result = $this->userService->updateRoleEmployees($employees);
            if (!$result) {
                return Common::errorResponse('Failed to update employee', 500);
            }
            return Common::successResponse('Update employee successfully', []);
        } catch (\Exception $e) {
            return Common::errorResponse('Failed to update employee: ' . $e->getMessage(), 500);
        }
    }
}