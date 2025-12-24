<?php

namespace App\Imports;

use App\Models\User;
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

        return new User([
            'User_name' => $r['user_name'] ?? $r['user'] ?? null,
            'User_Email' => $r['user_email'] ?? $r['email'] ?? null,
            // default password if not provided
            'User_password' => isset($r['user_password']) ? Hash::make($r['user_password']) : Hash::make('ChangeMe123'),
            'Role_id' => $r['role_id'] ?? null,
            'User_type' => $r['user_type'] ?? null,
            'User_status' => 1,
        ]);
    }
}
