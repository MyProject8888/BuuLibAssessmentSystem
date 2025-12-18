<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Imports\UsersImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['role']);

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('User_name', 'like', "%{$search}%")
                  ->orWhere('User_Email', 'like', "%{$search}%");
            });
        }

        // Filter by Role
        if ($request->has('role_id') && $request->role_id !== '') {
            $query->where('Role_id', $request->role_id);
        }

        // Filter by Status (accepts 1/0 or active/inactive)
        if ($request->has('status') && $request->status !== '') {
            $statusParam = $request->status;
            $statusValue = match (strtolower((string) $statusParam)) {
                'active' => '1',
                'inactive' => '0',
                default => (string) $statusParam,
            };
            $query->where('User_status', $statusValue);
        }

        // Filter by Account Type (internal/external)
        if ($request->has('user_type') && $request->user_type !== '') {
            $typeParam = strtolower((string) $request->user_type);
            $typeValue = match ($typeParam) {
                '1', 'internal' => 'internal',
                '0', 'external' => 'external',
                default => $typeParam,
            };
            $query->where('User_type', $typeValue);
        }

        $users = $query->paginate(10)->appends($request->except('page'));
        $roles = Role::all(); // Fetch roles for the create/edit forms
        
        if ($request->ajax()) {
            return view('User_Management.user_table', compact('users'))->render();
        }

        return view('User_Management.user', compact('users', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'User_name' => 'required|string|max:255',
            'User_Email' => 'required|email|unique:User,User_Email',
            'User_password' => 'required|string|min:6',
            'Role_id' => 'required|exists:Role,Role_id',
            'User_type' => 'required|in:internal,external',
        ]);

        User::create([
            'User_name' => $request->User_name,
            'User_Email' => $request->User_Email,
            'User_password' => Hash::make($request->User_password),
            'Role_id' => $request->Role_id,
            'User_type' => $request->User_type,
            'User_status' => '1', // Default active
            'User_created_at' => now(),
        ]);

        return redirect()->route('users')->with('success', 'เพิ่มผู้ใช้สำเร็จ');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'User_name' => 'required|string|max:255',
            'User_Email' => 'required|email|unique:User,User_Email,'.$id.',User_id',
            'Role_id' => 'required|exists:Role,Role_id',
            'User_type' => 'required|in:internal,external',
            'User_status' => 'required|in:0,1',
        ]);

        $data = [
            'User_name' => $request->User_name,
            'User_Email' => $request->User_Email,
            'Role_id' => $request->Role_id,
            'User_type' => $request->User_type,
            'User_status' => $request->User_status,
        ];

        if ($request->filled('User_password')) {
            $data['User_password'] = Hash::make($request->User_password);
        }

        $user->update($data);

        return redirect()->route('users')->with('success', 'อัปเดตข้อมูลผู้ใช้สำเร็จ');
    }

    public function toggleStatus(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'User_status' => 'required|in:0,1',
        ]);

        $user->update([
            'User_status' => $request->User_status,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'เปลี่ยนสถานะผู้ใช้สำเร็จ',
            'status' => $user->User_status
        ]);
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users')->with('success', 'ลบผู้ใช้สำเร็จ');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240',
        ], [
            'file.required' => 'กรุณาเลือกไฟล์',
            'file.mimes' => 'รองรับเฉพาะไฟล์ .xlsx, .xls, .csv เท่านั้น',
            'file.max' => 'ขนาดไฟล์ต้องไม่เกิน 10MB',
        ]);

        try {
            $import = new UsersImport();
            Excel::import($import, $request->file('file'));

            $imported = $import->getImported();
            $skipped = $import->getSkipped();
            $errors = $import->getErrors();

            $message = "นำเข้าข้อมูลสำเร็จ {$imported} รายการ";
            if ($skipped > 0) {
                $message .= ", ข้ามไป {$skipped} รายการ";
            }

            if (!empty($errors)) {
                return redirect()->route('users')
                    ->with('success', $message)
                    ->with('import_errors', $errors);
            }

            return redirect()->route('users')->with('success', $message);

        } catch (\Exception $e) {
            return redirect()->route('users')
                ->withErrors(['file' => 'เกิดข้อผิดพลาดในการนำเข้าไฟล์: ' . $e->getMessage()]);
        }
    }

    public function downloadTemplate()
    {
        $templatePath = public_path('templates/user_import_template.xlsx');
        
        if (!file_exists($templatePath)) {
            return redirect()->route('users')
                ->withErrors(['file' => 'ไม่พบไฟล์ Template']);
        }

        return response()->download($templatePath, 'user_import_template.xlsx');
    }
}
