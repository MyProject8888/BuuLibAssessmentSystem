<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Imports\UsersImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['role'])->visible(); // แสดงเฉพาะผู้ใช้ที่ไม่ถูกซ่อน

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

        // Return partial view for AJAX requests (both table and pagination)
        if ($request->has('ajax')) {
            $users = $query->paginate(10)->appends($request->except('page'));
            return view('User_Management.partials.table-with-pagination', compact('users'));
        }

        $users = $query->paginate(10)->appends($request->except('page'));
        $roles = Role::all(); // Fetch roles for the create/edit forms

        return view('User_Management.user', compact('users', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'User_name' => 'required|string|max:255|unique:User,User_name',
            'User_Email' => 'required|email|unique:User,User_Email',
            'User_password' => ['required', 'string', 'min:6', 'regex:/^[^\x{0E00}-\x{0E7F}]+$/u'],
            'Role_id' => 'required|exists:Role,Role_id',
            'User_type' => 'required|in:internal,external',
        ], [
            'User_name.required' => 'กรุณาระบุชื่อผู้ใช้',
            'User_name.string' => 'ชื่อผู้ใช้ต้องเป็นข้อความ',
            'User_name.max' => 'ชื่อผู้ใช้ต้องไม่เกิน 255 ตัวอักษร',
            'User_name.unique' => 'ชื่อผู้ใช้นี้ถูกใช้ไปแล้ว',
            'User_Email.required' => 'กรุณาระบุอีเมล',
            'User_Email.email' => 'รูปแบบอีเมลไม่ถูกต้อง',
            'User_Email.unique' => 'อีเมลนี้ถูกใช้ไปแล้ว',
            'User_password.required' => 'กรุณาระบุรหัสผ่าน',
            'User_password.string' => 'รหัสผ่านต้องเป็นข้อความ',
            'User_password.min' => 'รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร',
            'User_password.regex' => 'รหัสผ่านต้องไม่มีภาษาไทย',
            'Role_id.required' => 'กรุณาเลือกสิทธิ์การใช้งาน',
            'Role_id.exists' => 'สิทธิ์การใช้งานที่เลือกไม่มีในระบบ',
            'User_type.required' => 'กรุณาเลือกประเภทผู้ใช้',
            'User_type.in' => 'ประเภทผู้ใช้ต้องเป็น internal หรือ external',
        ]);

        $user = User::create([
            'User_name' => $request->User_name,
            'User_Email' => $request->User_Email,
            'User_password' => Hash::make($request->User_password),
            'Role_id' => $request->Role_id,
            'User_type' => $request->User_type,
            'User_status' => '1', // Default active
            'User_created_at' => now(),
        ]);

        return redirect()->route('users')->with('success', "เพิ่มผู้ใช้ \"{$user->User_name}\" ({$user->User_Email}) สำเร็จ");
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // ถ้า login_type เป็น 'buu' จะอนุญาตเฉพาะการแก้ไข Role เท่านั้น
        if ($user->login_type === 'buu') {
            $request->validate([
                'Role_id' => 'required|exists:Role,Role_id',
            ], [
                'Role_id.required' => 'กรุณาเลือกสิทธิ์การใช้งาน',
                'Role_id.exists' => 'สิทธิ์การใช้งานที่เลือกไม่มีในระบบ',
            ]);

            $data = [
                'Role_id' => $request->Role_id,
            ];
        } else {
            // สำหรับผู้ใช้ปกติ อนุญาตการแก้ไขทุกฟิลด์
            $request->validate([
                'User_name' => 'required|string|max:255|unique:User,User_name,'.$id.',User_id',
                'User_Email' => 'required|email|unique:User,User_Email,'.$id.',User_id',
                'Role_id' => 'required|exists:Role,Role_id',
                'User_type' => 'required|in:internal,external',
            ], [
                'User_name.required' => 'กรุณาระบุชื่อผู้ใช้',
                'User_name.string' => 'ชื่อผู้ใช้ต้องเป็นข้อความ',
                'User_name.max' => 'ชื่อผู้ใช้ต้องไม่เกิน 255 ตัวอักษร',
                'User_name.unique' => 'ชื่อผู้ใช้นี้ถูกใช้ไปแล้ว',
                'User_Email.required' => 'กรุณาระบุอีเมล',
                'User_Email.email' => 'รูปแบบอีเมลไม่ถูกต้อง',
                'User_Email.unique' => 'อีเมลนี้ถูกใช้ไปแล้ว',
                'Role_id.required' => 'กรุณาเลือกสิทธิ์การใช้งาน',
                'Role_id.exists' => 'สิทธิ์การใช้งานที่เลือกไม่มีในระบบ',
                'User_type.required' => 'กรุณาเลือกประเภทผู้ใช้',
                'User_type.in' => 'ประเภทผู้ใช้ต้องเป็น internal หรือ external',
            ]);

            $data = [
                'User_name' => $request->User_name,
                'User_Email' => $request->User_Email,
                'Role_id' => $request->Role_id,
                'User_type' => $request->User_type,
            ];

            if ($request->filled('User_password')) {
                // Validate password ถ้ามีการกรอก
                $request->validate([
                    'User_password' => ['string', 'min:6', 'regex:/^[^\x{0E00}-\x{0E7F}]+$/u'],
                ], [
                    'User_password.string' => 'รหัสผ่านต้องเป็นข้อความ',
                    'User_password.min' => 'รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร',
                    'User_password.regex' => 'รหัสผ่านต้องไม่มีภาษาไทย',
                ]);
                $data['User_password'] = Hash::make($request->User_password);
            }
        }

        $user->update($data);

        return redirect()->route('users')->with('success', 'อัปเดตข้อมูลผู้ใช้สำเร็จ');
    }

    public function toggleStatus(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'User_status' => 'required|in:0,1',
        ], [
            'User_status.required' => 'กรุณาระบุสถานะ',
            'User_status.in' => 'สถานะต้องเป็น 0 หรือ 1',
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
        $userName = $user->User_name;
        $userEmail = $user->User_Email;

        // ตรวจสอบว่าผู้ใช้มีแบบประเมินที่สร้างไว้หรือไม่
        if ($user->hasForms()) {
            // มีแบบประเมิน → ซ่อนแทนการลบ
            $user->update(['is_hidden' => 1, 'User_status' => '0']);

            return response()->json([
                'success' => true,
                'action' => 'hidden',
                'message' => "ผู้ใช้ \"{$userName}\" ถูกซ่อนเรียบร้อยแล้ว (เนื่องจากมีแบบประเมินที่สร้างไว้)"
            ]);
        }

        // ไม่มีแบบประเมิน → ลบจริง
        $user->delete();

        return response()->json([
            'success' => true,
            'action' => 'deleted',
            'message' => "ลบผู้ใช้ \"{$userName}\" ({$userEmail}) สำเร็จ"
        ]);
    }

    /**
     * ตรวจสอบก่อนลบว่าผู้ใช้มีแบบประเมินหรือไม่
     */
    public function checkBeforeDelete($id)
    {
        $user = User::findOrFail($id);
        $hasForms = $user->hasForms();
        $formCount = $user->forms()->count();

        return response()->json([
            'success' => true,
            'has_forms' => $hasForms,
            'form_count' => $formCount,
            'user_name' => $user->User_name,
            'message' => $hasForms
                ? "ผู้ใช้ \"{$user->User_name}\" มีแบบประเมินที่สร้างไว้ {$formCount} รายการ หากดำเนินการต่อ ผู้ใช้จะถูกซ่อนแทนการลบ"
                : "ผู้ใช้ \"{$user->User_name}\" ไม่มีแบบประเมินที่สร้างไว้ สามารถลบได้"
        ]);
    }

    /**
     * กู้คืนผู้ใช้ที่ถูกซ่อน
     */
    public function restore($id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_hidden' => 0]);

        return response()->json([
            'success' => true,
            'message' => "กู้คืนผู้ใช้ \"{$user->User_name}\" เรียบร้อยแล้ว"
        ]);
    }

    /**
     * แสดงผู้ใช้ที่ถูกซ่อน
     */
    public function hiddenUsers(Request $request)
    {
        $query = User::with(['role'])->hidden();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('User_name', 'like', "%{$search}%")
                  ->orWhere('User_Email', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(10)->appends($request->except('page'));

        if ($request->ajax()) {
            return view('User_Management.partials.hidden-users-table', compact('users'));
        }

        return view('User_Management.hidden_users', compact('users'));
    }

    /**
     * ลบผู้ใช้หลายรายการพร้อมกัน
     * ถ้าผู้ใช้มีแบบประเมิน → ซ่อน
     * ถ้าไม่มี → ลบจริง
     */
    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'exists:User,User_id'
        ], [
            'user_ids.required' => 'กรุณาเลือกผู้ใช้อย่างน้อยหนึ่งรายการ',
            'user_ids.array' => 'รูปแบบข้อมูลไม่ถูกต้อง',
            'user_ids.min' => 'กรุณาเลือกผู้ใช้อย่างน้อยหนึ่งรายการ',
            'user_ids.*.exists' => 'ผู้ใช้ที่เลือกไม่มีในระบบ',
        ]);

        $userIds = $request->input('user_ids');
        $deletedCount = 0;
        $hiddenCount = 0;
        $deletedUsers = [];
        $hiddenUsers = [];

        foreach ($userIds as $userId) {
            $user = User::find($userId);
            if ($user) {
                if ($user->hasForms()) {
                    // มีแบบประเมิน → ซ่อน
                    $user->update(['is_hidden' => 1, 'User_status' => '0']);
                    $hiddenCount++;
                    $hiddenUsers[] = $user->User_name;
                } else {
                    // ไม่มีแบบประเมิน → ลบจริง
                    $deletedUsers[] = $user->User_name;
                    $user->delete();
                    $deletedCount++;
                }
            }
        }

        $messages = [];
        if ($deletedCount > 0) {
            $messages[] = "ลบผู้ใช้แล้ว {$deletedCount} คน";
        }
        if ($hiddenCount > 0) {
            $messages[] = "ซ่อนผู้ใช้แล้ว {$hiddenCount} คน (เนื่องจากมีแบบประเมินที่สร้างไว้)";
        }

        return response()->json([
            'success' => true,
            'deleted_count' => $deletedCount,
            'hidden_count' => $hiddenCount,
            'deleted_users' => $deletedUsers,
            'hidden_users' => $hiddenUsers,
            'message' => implode(', ', $messages)
        ]);
    }

    public function importPreview(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240'
        ], [
            'file.required' => 'กรุณาเลือกไฟล์',
            'file.file' => 'ไฟล์ไม่ถูกต้อง',
            'file.mimes' => 'ไฟล์ต้องเป็น Excel (.xlsx, .xls) หรือ CSV',
            'file.max' => 'ไฟล์ต้องไม่เกิน 10 MB',
        ]);

        $storedPath = null;
        try {
            $file = $request->file('file');

            // read directly from PHP temp file (avoid missing-after-store issue)
            $tmpPath = $file->getRealPath();
            if (!$tmpPath || !is_readable($tmpPath)) {
                throw new \RuntimeException('ไม่สามารถอ่านไฟล์ชั่วคราวได้');
            }

            // สร้างโฟลเดอร์ถ้ายังไม่มี
            $importDir = storage_path('app/imports/tmp');
            if (!is_dir($importDir)) {
                mkdir($importDir, 0777, true);
            }

            // บันทึกไฟล์ก่อนเพื่อให้ใช้ได้ภายหลัง (ใช้ copy แทน move)
            $token = \Illuminate\Support\Str::random(40) . '.' . $file->getClientOriginalExtension();
            $storedFullPath = $importDir . '/' . $token;
            copy($tmpPath, $storedFullPath);

            // use PhpSpreadsheet to read preview from temp file
            $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($tmpPath);
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($tmpPath);
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, false);

            if (empty($rows) || count($rows) <= 1) {
                // cleanup if error
                if (file_exists($storedFullPath)) unlink($storedFullPath);
                return response()->json(['error' => 'ไม่มีข้อมูลในไฟล์หรือไม่มี header'], 422);
            }

            $headers = array_map(fn($h) => trim((string)$h), $rows[0]);
            $dataRows = array_slice($rows, 1);

            $preview = [];
            foreach ($dataRows as $index => $row) {
                $assoc = [];
                foreach ($headers as $i => $header) {
                    $assoc[$header] = $row[$i] ?? null;
                }

                // ข้ามแถวที่ว่างทั้งหมด (ไม่มีข้อมูลเลย)
                $hasData = false;
                foreach ($assoc as $value) {
                    if (!is_null($value) && trim((string)$value) !== '') {
                        $hasData = true;
                        break;
                    }
                }
                if (!$hasData) {
                    continue; // ข้ามแถวว่าง
                }

                // ดึงค่า role จากไฟล์
                $roleValue = $assoc['Role'] ?? $assoc['role'] ?? $assoc['Role_id'] ?? $assoc['role_id'] ?? null;

                // ตรวจสอบว่า role มีอยู่ในระบบหรือไม่
                $roleExists = false;
                if (!empty($roleValue)) {
                    if (is_numeric($roleValue)) {
                        $roleExists = \App\Models\Role::where('Role_id', (int)$roleValue)->exists();
                    } else {
                        $roleExists = \App\Models\Role::where('Role_name', $roleValue)->exists();
                    }
                }

                // ดึงค่า user_type
                $userTypeValue = $assoc['User_type'] ?? $assoc['user_type'] ?? null;
                $validUserTypes = ['internal', 'external'];
                $userTypeValid = !empty($userTypeValue) && in_array(strtolower(trim($userTypeValue)), $validUserTypes);

                // ดึงค่า status
                $statusValue = $assoc['status'] ?? $assoc['Status'] ?? $assoc['user_status'] ?? null;
                $validStatuses = ['0', '1', 0, 1, 'active', 'inactive', 'เปิดใช้งาน', 'ปิดใช้งาน', 'เปิด', 'ปิด', 'true', 'false'];
                $statusValid = !is_null($statusValue) && in_array(strtolower(trim((string)$statusValue)), array_map('strtolower', array_map('strval', $validStatuses)));

                $v = Validator::make([
                    'User_name' => $assoc['User_name'] ?? $assoc['user_name'] ?? null,
                    'User_Email' => $assoc['User_Email'] ?? $assoc['user_email'] ?? null,
                    'password' => $assoc['password'] ?? $assoc['Password'] ?? $assoc['user_password'] ?? null,
                ], [
                    'User_name' => 'required|string',
                    'User_Email' => 'required|email',
                    'password' => 'required|string|min:6',
                ], [
                    'User_name.required' => 'กรุณาระบุชื่อผู้ใช้',
                    'User_Email.required' => 'กรุณาระบุอีเมล',
                    'User_Email.email' => 'รูปแบบอีเมลไม่ถูกต้อง',
                    'password.required' => 'กรุณาระบุรหัสผ่าน',
                    'password.min' => 'รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร',
                ]);

                // เพิ่ม custom errors สำหรับ role, user_type, status
                $customErrors = $v->errors()->all();
                if (empty($roleValue)) {
                    $customErrors[] = 'กรุณาระบุ Role';
                } elseif (!$roleExists) {
                    $customErrors[] = 'Role "' . $roleValue . '" ไม่มีในระบบ';
                }
                if (empty($userTypeValue)) {
                    $customErrors[] = 'กรุณาระบุประเภทผู้ใช้ (internal/external)';
                } elseif (!$userTypeValid) {
                    $customErrors[] = 'ประเภทผู้ใช้ต้องเป็น internal หรือ external';
                }
                if (is_null($statusValue) || trim((string)$statusValue) === '') {
                    $customErrors[] = 'กรุณาระบุสถานะ (0/1)';
                } elseif (!$statusValid) {
                    $customErrors[] = 'สถานะไม่ถูกต้อง (ต้องเป็น 0 หรือ 1)';
                }

                $preview[] = [
                    'row' => $index + 2,
                    'data' => $assoc,
                    'valid' => $v->passes() && $roleExists && $userTypeValid && $statusValid,
                    'errors' => $customErrors,
                ];
            }

            return response()->json([
                'token' => $token,
                'headers' => $headers,
                'preview' => $preview,
            ]);
        } catch (\Throwable $e) {
            // cleanup stored copy if any
            if (!empty($storedFullPath) && file_exists($storedFullPath)) {
                unlink($storedFullPath);
            }
            Log::error('Import preview error: '.$e->getMessage(), ['exception' => $e]);
            if (config('app.debug')) {
                return response()->json(['error' => 'ไม่สามารถอ่านไฟล์ได้: '.$e->getMessage()], 500);
            }
            return response()->json(['error' => 'ไม่สามารถอ่านไฟล์ได้ (server error)'], 500);
        }
    }

    public function import(Request $request)
    {
        try {
            // allow token (tmp file) or direct file upload
            $request->validate([
                'token' => 'nullable|string',
                'file' => 'nullable|file|mimes:xlsx,xls,csv|max:10240'
            ], [
                'file.file' => 'ไฟล์ไม่ถูกต้อง',
                'file.mimes' => 'ไฟล์ต้องเป็น Excel (.xlsx, .xls) หรือ CSV',
                'file.max' => 'ไฟล์ต้องไม่เกิน 10 MB',
            ]);

            $import = new UsersImport;

            if ($request->filled('token')) {
                $fullPath = storage_path('app/imports/tmp/' . $request->token);
                if (!file_exists($fullPath)) {
                    Log::error('Import file not found: ' . $fullPath);
                    return redirect()->route('users')->with('error', 'ไฟล์นำเข้าไม่พบ โปรดลองใหม่');
                }
                Excel::import($import, $fullPath);
                // cleanup after import
                unlink($fullPath);
            } elseif ($request->hasFile('file')) {
                Excel::import($import, $request->file('file'));
            } else {
                if ($request->expectsJson()) {
                    return response()->json(['error' => 'ไม่มีไฟล์ให้ดำเนินการ'], 400);
                }
                return redirect()->route('users')->with('error', 'ไม่มีไฟล์ให้ดำเนินการ');
            }

            // ตรวจสอบว่ามี duplicate หรือไม่
            if ($import->hasDuplicates()) {
                $duplicateUsers = $import->getDuplicateUsers();
                $duplicateInFile = $import->getDuplicateInFile();

                $allDuplicates = [];

                // รูปแบบใหม่: array ของ object ที่มี name และ row
                if (!empty($duplicateUsers)) {
                    foreach ($duplicateUsers as $user) {
                        $allDuplicates[] = [
                            'name' => $user['name'],
                            'row' => $user['row'],
                            'type' => 'database'
                        ];
                    }
                }

                if (!empty($duplicateInFile)) {
                    foreach ($duplicateInFile as $user) {
                        $allDuplicates[] = [
                            'name' => $user['name'],
                            'row' => $user['row'],
                            'type' => 'file'
                        ];
                    }
                }

                $errorMessage = 'พบข้อมูลซ้ำ: ' . count($allDuplicates) . ' รายการ';

                if ($request->expectsJson()) {
                    return response()->json([
                        'error' => $errorMessage,
                        'error_type' => 'duplicate',
                        'duplicate_users' => $duplicateUsers,
                        'duplicate_in_file' => $duplicateInFile,
                        'all_duplicates' => $allDuplicates
                    ], 422);
                }
                return redirect()->route('users')->with('error', $errorMessage);
            }

            $importedCount = $import->getImportedCount();
            $totalCount = $import->getTotalCount();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'นำเข้าข้อมูลเรียบร้อยแล้ว',
                    'imported_count' => $importedCount,
                    'total_count' => $totalCount
                ]);
            }
            return redirect()->route('users')->with('success', "นำเข้าข้อมูลเรียบร้อยแล้ว ($importedCount รายการ)");
        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('Import DB error: ' . $e->getMessage(), ['exception' => $e]);

            // ตรวจสอบว่าเป็น duplicate entry error หรือไม่
            if ($e->errorInfo[1] == 1062) {
                // ดึงชื่อผู้ใช้ที่ซ้ำจาก error message
                preg_match("/Duplicate entry '([^']+)'/", $e->getMessage(), $matches);
                $duplicateValue = $matches[1] ?? 'ไม่ทราบ';

                $errorMessage = "พบข้อมูลซ้ำในระบบ: ชื่อผู้ใช้ \"$duplicateValue\" มีอยู่แล้วในฐานข้อมูล";

                if ($request->expectsJson()) {
                    return response()->json([
                        'error' => $errorMessage,
                        'error_type' => 'duplicate',
                        'duplicate_users' => [$duplicateValue]
                    ], 422);
                }
                return redirect()->route('users')->with('error', $errorMessage);
            }

            // error อื่นๆ
            if ($request->expectsJson()) {
                return response()->json(['error' => 'เกิดข้อผิดพลาดขณะนำเข้าข้อมูล กรุณาลองใหม่อีกครั้ง'], 500);
            }
            return redirect()->route('users')->with('error', 'เกิดข้อผิดพลาดขณะนำเข้าข้อมูล กรุณาลองใหม่อีกครั้ง');
        } catch (\Throwable $e) {
            Log::error('Import error: ' . $e->getMessage(), ['exception' => $e]);
            if ($request->expectsJson()) {
                return response()->json(['error' => 'เกิดข้อผิดพลาดขณะนำเข้า กรุณาลองใหม่อีกครั้ง'], 500);
            }
            return redirect()->route('users')->with('error', 'เกิดข้อผิดพลาดขณะนำเข้า กรุณาลองใหม่อีกครั้ง');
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

    /**
     * ค้นหาผู้ใช้สำหรับ dropdown (Typeahead)
     * คืนค่า JSON list: [{User_id, User_name, User_Email}, ...]
     */
    public function searchJson(Request $request)
    {
        $term = trim((string)$request->query('q', ''));
        if ($term === '') {
            // กรณีไม่พิมพ์อะไร ส่งคืน 10 คนแรก (เรียงตามชื่อ)
            $users = User::orderBy('User_name')
                ->limit(10)
                ->get(['User_id', 'User_name', 'User_Email']);
        } else {
            // ค้นหาตามชื่อ หรือ อีเมล
            $users = User::where(function($q) use ($term) {
                    $q->where('User_name', 'like', "%{$term}%")
                      ->orWhere('User_Email', 'like', "%{$term}%");
                })
                ->orderBy('User_name')
                ->limit(10)
                ->get(['User_id', 'User_name', 'User_Email']);
        }
        return response()->json($users);
    }
}
