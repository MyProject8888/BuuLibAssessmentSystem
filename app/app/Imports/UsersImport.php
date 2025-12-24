<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class UsersImport implements ToModel, WithHeadingRow
{
    /**
     * Map each row from spreadsheet to User model.
     * Adjust keys below to match your template headers (case-insensitive).
     */
    public function model(array $row)
    {
        // normalize keys (lowercase)
        $r = array_change_key_case($row, CASE_LOWER);

        // ข้ามแถวที่ว่างทั้งหมด
        $hasData = false;
        foreach ($r as $value) {
            if (!is_null($value) && trim((string)$value) !== '') {
                $hasData = true;
                break;
            }
        }
        if (!$hasData) {
            return null; // ข้ามแถวว่าง
        }

        // ตรวจสอบว่ามี user_name หรือไม่
        $userName = $r['user_name'] ?? $r['user'] ?? null;
        if (empty($userName)) {
            return null; // ข้ามถ้าไม่มีชื่อผู้ใช้
        }

        // หา Role_id จากชื่อ role ถ้าไม่ใช่ตัวเลข
        $roleId = null;
        if (!empty($r['role_id'])) {
            $roleId = $r['role_id'];
        } elseif (!empty($r['role'])) {
            // ถ้าเป็นตัวเลขก็ใช้ตรงๆ ถ้าเป็นชื่อก็ค้นหา
            if (is_numeric($r['role'])) {
                $roleId = (int)$r['role'];
            } else {
                $role = Role::where('Role_name', $r['role'])->first();
                $roleId = $role ? $role->Role_id : null;
            }
        }

        // กำหนด password
        $password = $r['password'] ?? $r['user_password'] ?? 'ChangeMe123';

        // กำหนด status (default = '1')
        // User_status เป็น enum('0', '1') ต้องส่งเป็น string
        $statusValue = $r['status'] ?? $r['user_status'] ?? '1';
        if (is_numeric($statusValue)) {
            $status = (string)(int)$statusValue; // แปลงเป็น '0' หรือ '1'
        } elseif (is_bool($statusValue)) {
            $status = $statusValue ? '1' : '0';
        } elseif (is_string($statusValue)) {
            $statusLower = strtolower(trim($statusValue));
            $status = in_array($statusLower, ['1', 'true', 'active', 'yes', 'เปิดใช้งาน', 'เปิด']) ? '1' : '0';
        } else {
            $status = '1'; // default
        }

        return new User([
            'User_name' => $r['user_name'] ?? $r['user'] ?? null,
            'User_Email' => $r['user_email'] ?? $r['email'] ?? null,
            'User_password' => Hash::make($password),
            'Role_id' => $roleId,
            'User_type' => $r['user_type'] ?? null,
            'User_status' => $status,
        ]);
    }
}
