<?php

namespace App\Services\Admin;

use App\Models\Manager;
use App\Models\Editor;

class UserService
{
    public function __construct()
    {

    }

    public function getAllEmployees()
    {
        try {
            $managers = Manager::all()->map(function ($manager) {
                return [
                    'id' => $manager->id,
                    'name' => $manager->name,
                    'email' => $manager->email,
                    'store_id' => $manager->store_id,
                    'role' => 'manager',
                ];
            });

            $editors = Editor::all()->map(function ($editor) {
                return [
                    'id' => $editor->id,
                    'name' => $editor->name,
                    'email' => $editor->email,
                    'store_id' => $editor->store_id,
                    'role' => 'editor',
                ];
            });

            return [...$managers, ...$editors];
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
            return [];
        }
    }

    public function addEmployee(array $data)
    {
        if (isset($data['role'])) {
            if ($data['role'] == 'manager') {
                Manager::create([
                    'email' => $data['email'],
                    'name' => $data['name'],
                    'phone' => $data['phone'],
                    'password' => $data['password'],
                    'store_id' => $data['store_id'],
                ]);
                return true;
            } else if ($data['role'] == 'editor') {
                Editor::create([
                    'email' => $data['email'],
                    'name' => $data['name'],
                    'phone' => $data['phone'],
                    'password' => $data['password'],
                    'store_id' => $data['store_id'],
                ]);
                return true;
            }
        }
        return false;
    }

    public function deleteEmployees(array $employees)
    {
        try {
            foreach ($employees as $employee) {
                if ($employee['role'] == 'manager') {
                    Manager::where('id', $employee['id'])->delete();
                    return true;
                } else if ($employee['role'] == 'editor') {
                    Editor::where('id', $employee['id'])->delete();
                    return true;
                }
            }
            return false;
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
            return false;
        }
    }

    public function updateRoleEmployees(array $employees)
    {
        try {
            foreach ($employees as $employee) {
                $id = $employee['id'];
                $newRole = $employee['role'];
                if ($newRole == 'manager') {
                    // Chuyển từ Editor sang Manager
                    $editor = Editor::find($id);
                    if ($editor) {
                        // Tạo mới Manager với thông tin từ Editor
                        $newManager = Manager::create([
                            'name' => $editor->name,
                            'email' => $editor->email,
                            'phone' => $editor->phone,
                            'password' => $editor->password,
                            'store_id' => $editor->store_id,
                        ]);
                        // Xóa Editor cũ
                        $editor->delete();
                    }
                } else if ($newRole == 'editor') {
                    // Chuyển từ Manager sang Editor
                    $manager = Manager::find($id);
                    if ($manager) {
                        // Tạo mới Editor với thông tin từ Manager
                        Editor::create([
                            'name' => $manager->name,
                            'email' => $manager->email,
                            'phone' => $manager->phone,
                            'password' => $manager->password,
                            'store_id' => $manager->store_id,
                        ]);
                        // Xóa Manager cũ
                        $manager->delete();
                    }
                }
            }
            return true;
        } catch (\Exception $e) {
            \Log::error('Error in updateRoleEmployees: ' . $e->getMessage());
            return false;
        }
    }
}