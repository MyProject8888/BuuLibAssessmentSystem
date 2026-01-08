<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;

class UsersImport implements ToCollection, WithHeadingRow
{
    /**
     * จำนวนแถวที่นำเข้าสำเร็จ
     */
    protected $importedCount = 0;

    /**
     * จำนวนแถวทั้งหมดที่ประมวลผล
     */
    protected $totalCount = 0;

    /**
     * รายชื่อ user ที่ซ้ำกับในฐานข้อมูล (พร้อมเลขแถว)
     */
    protected $duplicateUsers = [];

    /**
     * รายชื่อ user ที่ซ้ำกันในไฟล์ (พร้อมเลขแถว)
     */
    protected $duplicateInFile = [];

    /**
     * รายการ error ต่างๆ (พร้อมเลขแถว)
     */
    protected $rowErrors = [];

    /**
     * Process collection of rows
     */
    public function collection(Collection $rows)
    {
        $usersToImport = [];
        $userNamesInFile = [];
        $rowNumber = 1; // เริ่มจากแถว 1 (หลัง header)

        foreach ($rows as $row) {
            $rowNumber++; // เพิ่มทุกครั้งรวมถึงแถวว่าง (เพื่อให้ตรงกับเลขแถวใน Excel)
            $r = array_change_key_case($row->toArray(), CASE_LOWER);

            // ข้ามแถวที่ว่างทั้งหมด
            $hasData = false;
            foreach ($r as $value) {
                if (!is_null($value) && trim((string)$value) !== '') {
                    $hasData = true;
                    break;
                }
            }
            if (!$hasData) {
                continue;
            }

            $userName = $r['user_name'] ?? $r['user'] ?? null;
            if (empty($userName)) {
                $this->rowErrors[] = [
                    'row' => $rowNumber,
                    'message' => 'ไม่มีชื่อผู้ใช้ (User_name)'
                ];
                continue;
            }

            $this->totalCount++;

            // ตรวจสอบซ้ำในไฟล์
            if (in_array($userName, array_column($userNamesInFile, 'name'))) {
                $this->duplicateInFile[] = [
                    'name' => $userName,
                    'row' => $rowNumber
                ];
                continue;
            }
            $userNamesInFile[] = ['name' => $userName, 'row' => $rowNumber];

            // ตรวจสอบซ้ำในฐานข้อมูล
            if (User::where('User_name', $userName)->exists()) {
                $this->duplicateUsers[] = [
                    'name' => $userName,
                    'row' => $rowNumber
                ];
                continue;
            }

            $usersToImport[] = ['data' => $r, 'row' => $rowNumber];
        }

        // ถ้ามี duplicate ไม่ต้อง import
        if (!empty($this->duplicateUsers) || !empty($this->duplicateInFile)) {
            return;
        }

        // Import users ที่ผ่านการตรวจสอบ
        foreach ($usersToImport as $item) {
            $this->createUser($item['data']);
            $this->importedCount++;
        }
    }

    /**
     * สร้าง User จาก row data
     */
    protected function createUser(array $r)
    {
        // หา Role_id จากชื่อ role ถ้าไม่ใช่ตัวเลข
        $roleId = null;
        if (!empty($r['role_id'])) {
            $roleId = $r['role_id'];
        } elseif (!empty($r['role'])) {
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
        $statusValue = $r['status'] ?? $r['user_status'] ?? '1';
        if (is_numeric($statusValue)) {
            $status = (string)(int)$statusValue;
        } elseif (is_bool($statusValue)) {
            $status = $statusValue ? '1' : '0';
        } elseif (is_string($statusValue)) {
            $statusLower = strtolower(trim($statusValue));
            $status = in_array($statusLower, ['1', 'true', 'active', 'yes', 'เปิดใช้งาน', 'เปิด']) ? '1' : '0';
        } else {
            $status = '1';
        }

        User::create([
            'User_name' => $r['user_name'] ?? $r['user'] ?? null,
            'User_Email' => $r['user_email'] ?? $r['email'] ?? null,
            'User_password' => Hash::make($password),
            'Role_id' => $roleId,
            'User_type' => $r['user_type'] ?? null,
            'User_status' => $status,
        ]);
    }

    /**
     * ดึงจำนวนแถวที่นำเข้าสำเร็จ
     */
    public function getImportedCount(): int
    {
        return $this->importedCount;
    }

    /**
     * ดึงจำนวนแถวทั้งหมดที่ประมวลผล
     */
    public function getTotalCount(): int
    {
        return $this->totalCount;
    }

    /**
     * ดึงรายชื่อ user ที่ซ้ำกับในฐานข้อมูล (พร้อมเลขแถว)
     */
    public function getDuplicateUsers(): array
    {
        return $this->duplicateUsers;
    }

    /**
     * ดึงรายชื่อ user ที่ซ้ำกันในไฟล์ (พร้อมเลขแถว)
     */
    public function getDuplicateInFile(): array
    {
        return $this->duplicateInFile;
    }

    /**
     * ดึง row errors ทั้งหมด
     */
    public function getRowErrors(): array
    {
        return $this->rowErrors;
    }

    /**
     * ตรวจสอบว่ามี duplicate หรือไม่
     */
    public function hasDuplicates(): bool
    {
        return !empty($this->duplicateUsers) || !empty($this->duplicateInFile);
    }

    /**
     * ตรวจสอบว่ามี error หรือไม่
     */
    public function hasErrors(): bool
    {
        return !empty($this->rowErrors);
    }
}
