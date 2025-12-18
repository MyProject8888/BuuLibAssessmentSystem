<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class UsersImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    protected $imported = 0;
    protected $skipped = 0;
    protected $errors = [];

    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2; // +2 because of 0-index and header row

            try {
                // Validate required fields
                if (empty($row['user_name']) || empty($row['user_email'])) {
                    $this->errors[] = "แถวที่ {$rowNumber}: ชื่อผู้ใช้หรืออีเมลว่าง";
                    $this->skipped++;
                    continue;
                }

                // Check if email already exists
                if (User::where('User_Email', $row['user_email'])->exists()) {
                    $this->errors[] = "แถวที่ {$rowNumber}: อีเมล {$row['user_email']} มีอยู่ในระบบแล้ว";
                    $this->skipped++;
                    continue;
                }

                // Get role
                $roleName = $row['role'] ?? 'User';
                $role = Role::where('Role_name', $roleName)->first();
                if (!$role) {
                    // Default to User role
                    $role = Role::where('Role_name', 'User')->first();
                    if (!$role) {
                        $role = Role::first();
                    }
                }

                // Determine user type
                $userType = 'external'; // default
                if (!empty($row['user_type'])) {
                    $typeValue = strtolower(trim($row['user_type']));
                    if (in_array($typeValue, ['internal', 'ภายใน', 'บุคคลภายใน', '1'])) {
                        $userType = 'internal';
                    }
                }

                // Determine status
                $status = '1'; // default active
                if (isset($row['status'])) {
                    $statusValue = strtolower(trim($row['status']));
                    if (in_array($statusValue, ['0', 'inactive', 'ปิด', 'ปิดใช้งาน'])) {
                        $status = '0';
                    }
                }

                // Create user
                User::create([
                    'User_name' => trim($row['user_name']),
                    'User_Email' => trim($row['user_email']),
                    'User_password' => Hash::make($row['password'] ?? 'password123'),
                    'Role_id' => $role->Role_id,
                    'User_type' => $userType,
                    'User_status' => $status,
                    'User_created_at' => now(),
                ]);

                $this->imported++;

            } catch (\Exception $e) {
                $this->errors[] = "แถวที่ {$rowNumber}: " . $e->getMessage();
                $this->skipped++;
            }
        }
    }

    public function getImported(): int
    {
        return $this->imported;
    }

    public function getSkipped(): int
    {
        return $this->skipped;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
