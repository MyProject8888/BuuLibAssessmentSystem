<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Imports\UsersImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['role']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('User_name', 'like', "%{$search}%")
                  ->orWhere('User_Email', 'like', "%{$search}%");
            });
        }

        // Filter by Role
        if ($request->filled('role_id')) {
            $query->where('Role_id', $request->role_id);
        }

        // Filter by Status (accepts 1/0 or active/inactive)
        if ($request->filled('status')) {
            $statusParam = $request->status;
            $statusValue = match (strtolower((string) $statusParam)) {
                'active' => '1',
                'inactive' => '0',
                default => (string) $statusParam,
            };
            $query->where('User_status', $statusValue);
        }

        // Filter by Account Type (internal/external)
        if ($request->filled('user_type')) {
            $typeParam = strtolower((string) $request->user_type);
            $typeValue = match ($typeParam) {
                '1', 'internal' => 'internal',
                '0', 'external' => 'external',
                default => $typeParam,
            };
            $query->where('User_type', $typeValue);
        }

        // Return partial view for AJAX requests
        if ($request->has('ajax')) {
            $users = $query->paginate(10)->appends($request->except('page'));
            return view('User_Management.user_table', compact('users'));
        }

        $users = $query->paginate(10)->appends($request->except('page'));
        $roles = Role::all(); // Fetch roles for the create/edit forms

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
        ]);

        $data = [
            'User_name' => $request->User_name,
            'User_Email' => $request->User_Email,
            'Role_id' => $request->Role_id,
            'User_type' => $request->User_type,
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

    public function importPreview(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240'
        ]);

        $storedPath = null;
        try {
            $file = $request->file('file');

            // read directly from PHP temp file (avoid missing-after-store issue)
            $tmpPath = $file->getRealPath();
            if (!$tmpPath || !is_readable($tmpPath)) {
                throw new \RuntimeException('ไม่สามารถอ่านไฟล์ชั่วคราวได้');
            }

            // use PhpSpreadsheet to read preview from temp file
            $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($tmpPath);
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($tmpPath);
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, false);

            if (empty($rows) || count($rows) <= 1) {
                return response()->json(['error' => 'ไม่มีข้อมูลในไฟล์หรือไม่มี header'], 422);
            }

            // store a copy for later import and create token
            $storedPath = $file->store('imports/tmp'); // returns path like imports/tmp/xxxx.xlsx

            $headers = array_map(fn($h) => trim((string)$h), $rows[0]);
            $dataRows = array_slice($rows, 1);

            $preview = [];
            foreach ($dataRows as $index => $row) {
                $assoc = [];
                foreach ($headers as $i => $header) {
                    $assoc[$header] = $row[$i] ?? null;
                }

                $v = Validator::make([
                    'User_name' => $assoc['User_name'] ?? $assoc['user_name'] ?? null,
                    'User_Email' => $assoc['User_Email'] ?? $assoc['user_email'] ?? null,
                ], [
                    'User_name' => 'required|string',
                    'User_Email' => 'required|email',
                ]);

                $preview[] = [
                    'row' => $index + 2,
                    'data' => $assoc,
                    'valid' => $v->passes(),
                    'errors' => $v->errors()->all(),
                ];
            }

            return response()->json([
                'token' => basename($storedPath),
                'headers' => $headers,
                'preview' => $preview,
            ]);
        } catch (\Throwable $e) {
            // cleanup stored copy if any
            if (!empty($storedPath)) Storage::delete($storedPath);
            \Log::error('Import preview error: '.$e->getMessage(), ['exception' => $e]);
            if (config('app.debug')) {
                return response()->json(['error' => 'ไม่สามารถอ่านไฟล์ได้: '.$e->getMessage()], 500);
            }
            return response()->json(['error' => 'ไม่สามารถอ่านไฟล์ได้ (server error)'], 500);
        }
    }

    public function import(Request $request)
    {
        // allow token (tmp file) or direct file upload
        $request->validate([
            'token' => 'nullable|string',
            'file' => 'nullable|file|mimes:xlsx,xls,csv|max:10240'
        ]);

        if ($request->filled('token')) {
            $tmpPath = 'imports/tmp/' . $request->token;
            if (!Storage::exists($tmpPath)) {
                return redirect()->route('users')->with('error', 'ไฟล์นำเข้าไม่พบ โปรดลองใหม่');
            }
            $fullPath = storage_path('app/' . $tmpPath);
            Excel::import(new UsersImport, $fullPath);
            Storage::delete($tmpPath);
        } elseif ($request->hasFile('file')) {
            Excel::import(new UsersImport, $request->file('file'));
        } else {
            return redirect()->route('users')->with('error', 'ไม่มีไฟล์ให้ดำเนินการ');
        }

        return redirect()->route('users')->with('success', 'นำเข้าข้อมูลเรียบร้อยแล้ว');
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
