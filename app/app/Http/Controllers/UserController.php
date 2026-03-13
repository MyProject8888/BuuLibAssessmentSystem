<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Imports\UsersImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

/**
 * UserController - จัดการข้อมูลผู้ใช้ในระบบ
 *
 * ความรับผิดชอบหลัก:
 * - CRUD ผู้ใช้ (สร้าง, อ่าน, แก้ไข, ลบ)
 * - เปิด/ปิดสถานะผู้ใช้ (toggle status)
 * - ซ่อน/กู้คืนผู้ใช้ (soft-delete: ถ้ามีแบบประเมินจะซ่อนแทนการลบจริง)
 * - นำเข้าผู้ใช้จากไฟล์ Excel/CSV (import with preview)
 * - ค้นหาผู้ใช้สำหรับ dropdown (JSON API)
 *
 * หมายเหตุ:
 * - ผู้ใช้ที่ login_type = 'buu' เป็นบัญชีจาก BUU (มหาวิทยาลัย) แก้ไขได้เฉพาะ Role
 * - ผู้ใช้ที่มีแบบประเมิน (forms) จะไม่ถูกลบจริง แต่จะถูก "ซ่อน" (is_hidden = 1)
 * - User_type แบ่งเป็น 'internal' (ภายใน) และ 'external' (ภายนอก)
 */
class UserController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 1) แสดงรายการผู้ใช้ (Index)
    |--------------------------------------------------------------------------
    */

    /**
     * แสดงรายการผู้ใช้ทั้งหมด (ที่ไม่ถูกซ่อน) พร้อมระบบค้นหาและกรอง
     *
     * รองรับ query parameters:
     * - search    : ค้นหาด้วยชื่อหรืออีเมล
     * - role_id   : กรองตาม Role
     * - status    : กรองตามสถานะ (1=active, 0=inactive)
     * - user_type : กรองตามประเภท (internal/external)
     * - ajax      : ถ้ามี param นี้จะคืน partial view แทน (สำหรับรีเฟรชตารางผ่าน AJAX)
     *
     * @return \Illuminate\View\View|\Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = User::with(['role'])->visible();

        // --- ค้นหาด้วยชื่อหรืออีเมล ---
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('User_name', 'like', "%{$search}%")
                  ->orWhere('User_Email', 'like', "%{$search}%");
            });
        }

        // --- กรองตาม Role ---
        if ($request->filled('role_id')) {
            $query->where('Role_id', $request->role_id);
        }

        // --- กรองตามสถานะ (รับได้ทั้ง 1/0 หรือ active/inactive) ---
        if ($request->filled('status')) {
            $statusValue = match (strtolower((string) $request->status)) {
                'active'   => '1',
                'inactive' => '0',
                default    => (string) $request->status,
            };
            $query->where('User_status', $statusValue);
        }

        // --- กรองตามประเภทผู้ใช้ (internal/external) ---
        if ($request->filled('user_type')) {
            $typeValue = match (strtolower((string) $request->user_type)) {
                '1', 'internal' => 'internal',
                '0', 'external' => 'external',
                default         => strtolower((string) $request->user_type),
            };
            $query->where('User_type', $typeValue);
        }

        $users = $query->paginate(10)->appends($request->except('page'));

        // AJAX request → คืน partial view (เฉพาะตาราง + pagination)
        if ($request->has('ajax')) {
            return view('User_Management.partials.table-with-pagination', compact('users'));
        }

        // ดึง roles ทั้งหมดส่งไปให้ form สร้าง/แก้ไขผู้ใช้
        $roles = Role::all();

        return view('User_Management.user', compact('users', 'roles'));
    }

    /*
    |--------------------------------------------------------------------------
    | 2) CRUD ผู้ใช้ (สร้าง, แก้ไข, ลบ)
    |--------------------------------------------------------------------------
    */

    /**
     * สร้างผู้ใช้ใหม่
     *
     * Validation:
     * - ชื่อผู้ใช้ต้องไม่ซ้ำ, อีเมลต้องไม่ซ้ำ
     * - รหัสผ่านขั้นต่ำ 6 ตัวอักษร, ห้ามมีภาษาไทย
     * - ผู้ใช้ใหม่จะมีสถานะ active (User_status = '1') เป็นค่าเริ่มต้น
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'User_name'     => 'required|string|max:255|unique:User,User_name',
            'User_Email'    => 'required|email|unique:User,User_Email',
            'User_password' => ['required', 'string', 'min:6', 'regex:/^[^\x{0E00}-\x{0E7F}]+$/u'],
            'Role_id'       => 'required|exists:Role,Role_id',
            'User_type'     => 'required|in:internal,external',
        ], [
            'User_name.required'     => 'กรุณาระบุชื่อผู้ใช้',
            'User_name.string'       => 'ชื่อผู้ใช้ต้องเป็นข้อความ',
            'User_name.max'          => 'ชื่อผู้ใช้ต้องไม่เกิน 255 ตัวอักษร',
            'User_name.unique'       => 'ชื่อผู้ใช้นี้ถูกใช้ไปแล้ว',
            'User_Email.required'    => 'กรุณาระบุอีเมล',
            'User_Email.email'       => 'รูปแบบอีเมลไม่ถูกต้อง',
            'User_Email.unique'      => 'อีเมลนี้ถูกใช้ไปแล้ว',
            'User_password.required' => 'กรุณาระบุรหัสผ่าน',
            'User_password.string'   => 'รหัสผ่านต้องเป็นข้อความ',
            'User_password.min'      => 'รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร',
            'User_password.regex'    => 'รหัสผ่านต้องไม่มีภาษาไทย',
            'Role_id.required'       => 'กรุณาเลือกสิทธิ์การใช้งาน',
            'Role_id.exists'         => 'สิทธิ์การใช้งานที่เลือกไม่มีในระบบ',
            'User_type.required'     => 'กรุณาเลือกประเภทผู้ใช้',
            'User_type.in'           => 'ประเภทผู้ใช้ต้องเป็น internal หรือ external',
        ]);

        $user = User::create([
            'User_name'       => $request->User_name,
            'User_Email'      => $request->User_Email,
            'User_password'   => Hash::make($request->User_password),
            'Role_id'         => $request->Role_id,
            'User_type'       => $request->User_type,
            'User_status'     => '1',
            'User_created_at' => now(),
        ]);

        return redirect()->route('users')->with('success', "เพิ่มผู้ใช้ \"{$user->User_name}\" ({$user->User_Email}) สำเร็จ");
    }

    /**
     * แก้ไขข้อมูลผู้ใช้
     *
     * กรณีพิเศษ:
     * - ผู้ใช้ login_type = 'buu' (บัญชี BUU) → แก้ไขได้เฉพาะ Role เท่านั้น
     * - ผู้ใช้ปกติ → แก้ไขได้ทุกฟิลด์ (ชื่อ, อีเมล, รหัสผ่าน, Role, ประเภท)
     * - รหัสผ่านเป็น optional ในการแก้ไข (ถ้าไม่กรอกจะไม่เปลี่ยน)
     *
     * @param int $id User_id ของผู้ใช้ที่ต้องการแก้ไข
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // ─── กรณีบัญชี BUU: แก้ไขได้เฉพาะ Role ─────────────────────
        if ($user->login_type === 'buu') {
            $request->validate([
                'Role_id' => 'required|exists:Role,Role_id',
            ], [
                'Role_id.required' => 'กรุณาเลือกสิทธิ์การใช้งาน',
                'Role_id.exists'   => 'สิทธิ์การใช้งานที่เลือกไม่มีในระบบ',
            ]);

            $data = ['Role_id' => $request->Role_id];

        // ─── กรณีบัญชีปกติ: แก้ไขได้ทุกฟิลด์ ────────────────────────
        } else {
            $request->validate([
                'User_name'  => 'required|string|max:255|unique:User,User_name,' . $id . ',User_id',
                'User_Email' => 'required|email|unique:User,User_Email,' . $id . ',User_id',
                'Role_id'    => 'required|exists:Role,Role_id',
                'User_type'  => 'required|in:internal,external',
            ], [
                'User_name.required'  => 'กรุณาระบุชื่อผู้ใช้',
                'User_name.string'    => 'ชื่อผู้ใช้ต้องเป็นข้อความ',
                'User_name.max'       => 'ชื่อผู้ใช้ต้องไม่เกิน 255 ตัวอักษร',
                'User_name.unique'    => 'ชื่อผู้ใช้นี้ถูกใช้ไปแล้ว',
                'User_Email.required' => 'กรุณาระบุอีเมล',
                'User_Email.email'    => 'รูปแบบอีเมลไม่ถูกต้อง',
                'User_Email.unique'   => 'อีเมลนี้ถูกใช้ไปแล้ว',
                'Role_id.required'    => 'กรุณาเลือกสิทธิ์การใช้งาน',
                'Role_id.exists'      => 'สิทธิ์การใช้งานที่เลือกไม่มีในระบบ',
                'User_type.required'  => 'กรุณาเลือกประเภทผู้ใช้',
                'User_type.in'        => 'ประเภทผู้ใช้ต้องเป็น internal หรือ external',
            ]);

            $data = [
                'User_name'  => $request->User_name,
                'User_Email' => $request->User_Email,
                'Role_id'    => $request->Role_id,
                'User_type'  => $request->User_type,
            ];

            // ถ้ามีการกรอกรหัสผ่านใหม่ → validate แล้ว hash
            if ($request->filled('User_password')) {
                $request->validate([
                    'User_password' => ['string', 'min:6', 'regex:/^[^\x{0E00}-\x{0E7F}]+$/u'],
                ], [
                    'User_password.string' => 'รหัสผ่านต้องเป็นข้อความ',
                    'User_password.min'    => 'รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร',
                    'User_password.regex'  => 'รหัสผ่านต้องไม่มีภาษาไทย',
                ]);
                $data['User_password'] = Hash::make($request->User_password);
            }
        }

        $user->update($data);

        return redirect()->route('users')->with('success', 'อัปเดตข้อมูลผู้ใช้สำเร็จ');
    }

    /**
     * ลบผู้ใช้ (Soft-delete strategy)
     *
     * ลอจิกการลบ:
     * - ถ้าผู้ใช้มีแบบประเมิน (forms) ที่สร้างไว้ → ซ่อนแทนการลบ (is_hidden=1, status=0)
     * - ถ้าไม่มีแบบประเมิน → ลบออกจากฐานข้อมูลจริง
     *
     * @param int $id User_id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $userName = $user->User_name;
        $userEmail = $user->User_Email;

        // มีแบบประเมิน → ซ่อนแทนการลบ (เพื่อรักษาข้อมูลที่เกี่ยวข้อง)
        if ($user->hasForms()) {
            $user->update(['is_hidden' => 1, 'User_status' => '0']);

            return response()->json([
                'success' => true,
                'action'  => 'hidden',
                'message' => "ผู้ใช้ \"{$userName}\" ถูกซ่อนเรียบร้อยแล้ว (เนื่องจากมีแบบประเมินที่สร้างไว้)"
            ]);
        }

        // ไม่มีแบบประเมิน → ลบจริง
        $user->delete();

        return response()->json([
            'success' => true,
            'action'  => 'deleted',
            'message' => "ลบผู้ใช้ \"{$userName}\" ({$userEmail}) สำเร็จ"
        ]);
    }

    /**
     * ลบผู้ใช้หลายรายการพร้อมกัน (Bulk Delete)
     *
     * ใช้ลอจิกเดียวกับ destroy():
     * - ถ้ามีแบบประเมิน → ซ่อน
     * - ถ้าไม่มี → ลบจริง
     *
     * @return \Illuminate\Http\JsonResponse  สรุปจำนวนที่ลบ/ซ่อน
     */
    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'user_ids'   => 'required|array|min:1',
            'user_ids.*' => 'exists:User,User_id'
        ], [
            'user_ids.required'  => 'กรุณาเลือกผู้ใช้อย่างน้อยหนึ่งรายการ',
            'user_ids.array'     => 'รูปแบบข้อมูลไม่ถูกต้อง',
            'user_ids.min'       => 'กรุณาเลือกผู้ใช้อย่างน้อยหนึ่งรายการ',
            'user_ids.*.exists'  => 'ผู้ใช้ที่เลือกไม่มีในระบบ',
        ]);

        $deletedCount = 0;
        $hiddenCount  = 0;
        $deletedUsers = [];
        $hiddenUsers  = [];

        foreach ($request->input('user_ids') as $userId) {
            $user = User::find($userId);
            if (!$user) {
                continue;
            }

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

        // สร้างข้อความสรุปผลลัพธ์
        $messages = [];
        if ($deletedCount > 0) {
            $messages[] = "ลบผู้ใช้แล้ว {$deletedCount} คน";
        }
        if ($hiddenCount > 0) {
            $messages[] = "ซ่อนผู้ใช้แล้ว {$hiddenCount} คน (เนื่องจากมีแบบประเมินที่สร้างไว้)";
        }

        return response()->json([
            'success'       => true,
            'deleted_count' => $deletedCount,
            'hidden_count'  => $hiddenCount,
            'deleted_users' => $deletedUsers,
            'hidden_users'  => $hiddenUsers,
            'message'       => implode(', ', $messages)
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | 3) สถานะและการซ่อน/กู้คืนผู้ใช้
    |--------------------------------------------------------------------------
    */

    /**
     * สลับสถานะผู้ใช้ (เปิด/ปิดการใช้งาน)
     *
     * @param int $id User_id
     * @return \Illuminate\Http\JsonResponse
     */
    public function toggleStatus(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'User_status' => 'required|in:0,1',
        ], [
            'User_status.required' => 'กรุณาระบุสถานะ',
            'User_status.in'       => 'สถานะต้องเป็น 0 หรือ 1',
        ]);

        $user->update(['User_status' => $request->User_status]);

        return response()->json([
            'success' => true,
            'message' => 'เปลี่ยนสถานะผู้ใช้สำเร็จ',
            'status'  => $user->User_status
        ]);
    }

    /**
     * ตรวจสอบก่อนลบ ว่าผู้ใช้มีแบบประเมินหรือไม่
     * ใช้เรียกจาก frontend ก่อนแสดง confirmation dialog
     *
     * @param int $id User_id
     * @return \Illuminate\Http\JsonResponse  { has_forms, form_count, message }
     */
    public function checkBeforeDelete($id)
    {
        $user = User::findOrFail($id);
        $hasForms  = $user->hasForms();
        $formCount = $user->forms()->count();

        return response()->json([
            'success'    => true,
            'has_forms'  => $hasForms,
            'form_count' => $formCount,
            'user_name'  => $user->User_name,
            'message'    => $hasForms
                ? "ผู้ใช้ \"{$user->User_name}\" มีแบบประเมินที่สร้างไว้ {$formCount} รายการ หากดำเนินการต่อ ผู้ใช้จะถูกซ่อนแทนการลบ"
                : "ผู้ใช้ \"{$user->User_name}\" ไม่มีแบบประเมินที่สร้างไว้ สามารถลบได้"
        ]);
    }

    /**
     * กู้คืนผู้ใช้ที่ถูกซ่อน (restore)
     *
     * @param int $id User_id
     * @return \Illuminate\Http\JsonResponse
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
     * แสดงรายการผู้ใช้ที่ถูกซ่อน (Hidden Users)
     * รองรับ AJAX partial view เช่นเดียวกับ index()
     *
     * @return \Illuminate\View\View|\Illuminate\Http\Response
     */
    public function hiddenUsers(Request $request)
    {
        $query = User::with(['role'])->hidden();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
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

    /*
    |--------------------------------------------------------------------------
    | 4) นำเข้าผู้ใช้จากไฟล์ Excel/CSV (Import)
    |--------------------------------------------------------------------------
    |
    | ขั้นตอนการ Import (2 ขั้นตอน):
    |   1. importPreview()  → อัปโหลดไฟล์ → อ่าน preview → validate แต่ละแถว → คืน JSON
    |   2. import()         → ยืนยัน import จริง (ใช้ token จาก preview หรืออัปโหลดไฟล์ใหม่)
    |
    | ไฟล์ที่อัปโหลดจะถูกเก็บชั่วคราวที่ storage/app/imports/tmp/
    | และจะถูกลบออกหลัง import สำเร็จ หรือเมื่อเกิดข้อผิดพลาด
    */

    /**
     * แสดง preview ข้อมูลจากไฟล์ก่อน import จริง
     *
     * ขั้นตอน:
     * 1. รับไฟล์ Excel/CSV จาก request
     * 2. บันทึกสำเนาไว้ใน storage (สร้าง token สำหรับอ้างอิง)
     * 3. อ่านข้อมูลจากไฟล์ด้วย PhpSpreadsheet
     * 4. Validate แต่ละแถว (ชื่อ, อีเมล, รหัสผ่าน, role, ประเภท, สถานะ)
     * 5. คืน JSON ที่มี: token, headers, preview (แต่ละแถวพร้อมสถานะ valid/errors)
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function importPreview(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240'
        ], [
            'file.required' => 'กรุณาเลือกไฟล์',
            'file.file'     => 'ไฟล์ไม่ถูกต้อง',
            'file.mimes'    => 'ไฟล์ต้องเป็น Excel (.xlsx, .xls) หรือ CSV',
            'file.max'      => 'ไฟล์ต้องไม่เกิน 10 MB',
        ]);

        $storedFullPath = null;

        try {
            $file   = $request->file('file');
            $tmpPath = $file->getRealPath();

            if (!$tmpPath || !is_readable($tmpPath)) {
                throw new \RuntimeException('ไม่สามารถอ่านไฟล์ชั่วคราวได้');
            }

            // --- บันทึกสำเนาไฟล์ไว้ใช้ตอน import จริง ---
            $importDir = storage_path('app/imports/tmp');
            if (!is_dir($importDir)) {
                mkdir($importDir, 0777, true);
            }

            $token          = \Illuminate\Support\Str::random(40) . '.' . $file->getClientOriginalExtension();
            $storedFullPath = $importDir . '/' . $token;
            copy($tmpPath, $storedFullPath);

            // --- อ่านข้อมูลจากไฟล์ด้วย PhpSpreadsheet ---
            $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($tmpPath);
            $reader->setReadDataOnly(true);
            $rows = $reader->load($tmpPath)->getActiveSheet()->toArray(null, true, true, false);

            // ตรวจสอบว่ามี header + ข้อมูลอย่างน้อย 1 แถว
            if (empty($rows) || count($rows) <= 1) {
                if (file_exists($storedFullPath)) {
                    unlink($storedFullPath);
                }
                return response()->json(['error' => 'ไม่มีข้อมูลในไฟล์หรือไม่มี header'], 422);
            }

            $headers  = array_map(fn($h) => trim((string) $h), $rows[0]);
            $dataRows = array_slice($rows, 1);

            // --- Validate แต่ละแถว สร้าง preview ---
            $preview = [];
            foreach ($dataRows as $index => $row) {
                $assoc = $this->mapRowToAssoc($headers, $row);

                // ข้ามแถวว่าง (ทุกคอลัมน์เป็นค่าว่าง)
                if (!$this->rowHasData($assoc)) {
                    continue;
                }

                // Validate ข้อมูลของแถวนี้
                $rowValidation = $this->validateImportRow($assoc);

                $preview[] = [
                    'row'    => $index + 2, // +2 เพราะ index เริ่มจาก 0 + แถว header
                    'data'   => $assoc,
                    'valid'  => $rowValidation['valid'],
                    'errors' => $rowValidation['errors'],
                ];
            }

            return response()->json([
                'token'   => $token,
                'headers' => $headers,
                'preview' => $preview,
            ]);
        } catch (\Throwable $e) {
            // ลบไฟล์สำเนาถ้ามีข้อผิดพลาด
            if (!empty($storedFullPath) && file_exists($storedFullPath)) {
                unlink($storedFullPath);
            }

            Log::error('Import preview error: ' . $e->getMessage(), ['exception' => $e]);

            $errorMsg = config('app.debug')
                ? 'ไม่สามารถอ่านไฟล์ได้: ' . $e->getMessage()
                : 'ไม่สามารถอ่านไฟล์ได้ (server error)';

            return response()->json(['error' => $errorMsg], 500);
        }
    }

    /**
     * นำเข้าผู้ใช้จากไฟล์ Excel/CSV จริง
     *
     * รับข้อมูลได้ 2 แบบ:
     * - token: อ้างอิงไฟล์ที่บันทึกไว้จาก importPreview()
     * - file:  อัปโหลดไฟล์ใหม่โดยตรง
     *
     * หลัง import สำเร็จ จะลบไฟล์ชั่วคราวออก
     * รองรับทั้ง JSON response (AJAX) และ redirect (form submit)
     *
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function import(Request $request)
    {
        try {
            $request->validate([
                'token' => 'nullable|string',
                'file'  => 'nullable|file|mimes:xlsx,xls,csv|max:10240'
            ], [
                'file.file'  => 'ไฟล์ไม่ถูกต้อง',
                'file.mimes' => 'ไฟล์ต้องเป็น Excel (.xlsx, .xls) หรือ CSV',
                'file.max'   => 'ไฟล์ต้องไม่เกิน 10 MB',
            ]);

            $import = new UsersImport;

            // --- เลือก source ของไฟล์: token หรือ file upload ---
            if ($request->filled('token')) {
                // ใช้ไฟล์ที่บันทึกไว้จาก importPreview()
                $fullPath = storage_path('app/imports/tmp/' . $request->token);
                if (!file_exists($fullPath)) {
                    Log::error('Import file not found: ' . $fullPath);
                    return redirect()->route('users')->with('error', 'ไฟล์นำเข้าไม่พบ โปรดลองใหม่');
                }
                Excel::import($import, $fullPath);
                unlink($fullPath); // ลบไฟล์ชั่วคราวหลัง import สำเร็จ

            } elseif ($request->hasFile('file')) {
                // อัปโหลดไฟล์ใหม่โดยตรง
                Excel::import($import, $request->file('file'));

            } else {
                return $this->importErrorResponse($request, 'ไม่มีไฟล์ให้ดำเนินการ', 400);
            }

            // --- ตรวจสอบข้อมูลซ้ำ (duplicates) ---
            if ($import->hasDuplicates()) {
                return $this->handleDuplicateResponse($request, $import);
            }

            // --- Import สำเร็จ ---
            $importedCount = $import->getImportedCount();
            $totalCount    = $import->getTotalCount();

            if ($request->expectsJson()) {
                return response()->json([
                    'success'        => true,
                    'message'        => 'นำเข้าข้อมูลเรียบร้อยแล้ว',
                    'imported_count' => $importedCount,
                    'total_count'    => $totalCount
                ]);
            }

            return redirect()->route('users')->with('success', "นำเข้าข้อมูลเรียบร้อยแล้ว ($importedCount รายการ)");

        } catch (\Illuminate\Database\QueryException $e) {
            return $this->handleImportDbError($request, $e);

        } catch (\Throwable $e) {
            Log::error('Import error: ' . $e->getMessage(), ['exception' => $e]);
            return $this->importErrorResponse($request, 'เกิดข้อผิดพลาดขณะนำเข้า กรุณาลองใหม่อีกครั้ง', 500);
        }
    }

    /**
     * ดาวน์โหลดไฟล์ Template สำหรับ import ผู้ใช้
     * ไฟล์อยู่ที่ public/templates/user_import_template.xlsx
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse|\Illuminate\Http\RedirectResponse
     */
    public function downloadTemplate()
    {
        $templatePath = public_path('templates/user_import_template.xlsx');

        if (!file_exists($templatePath)) {
            return redirect()->route('users')
                ->withErrors(['file' => 'ไม่พบไฟล์ Template']);
        }

        return response()->download($templatePath, 'user_import_template.xlsx');
    }

    /*
    |--------------------------------------------------------------------------
    | 5) API ค้นหาผู้ใช้ (JSON)
    |--------------------------------------------------------------------------
    */

    /**
     * ค้นหาผู้ใช้สำหรับ dropdown / typeahead
     *
     * Query parameter:
     * - q : คำค้นหา (ชื่อหรืออีเมล) ถ้าไม่ระบุจะคืน 10 คนแรก
     *
     * @return \Illuminate\Http\JsonResponse  [{User_id, User_name, User_Email}, ...]
     */
    public function searchJson(Request $request)
    {
        $term  = trim((string) $request->query('q', ''));
        $query = User::orderBy('User_name')->limit(10);

        if ($term !== '') {
            $query->where(function ($q) use ($term) {
                $q->where('User_name', 'like', "%{$term}%")
                  ->orWhere('User_Email', 'like', "%{$term}%");
            });
        }

        return response()->json(
            $query->get(['User_id', 'User_name', 'User_Email'])
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 6) Private Helper Methods
    |--------------------------------------------------------------------------
    */

    /**
     * แปลงแถวข้อมูลเป็น associative array โดยใช้ headers เป็น key
     */
    private function mapRowToAssoc(array $headers, array $row): array
    {
        $assoc = [];
        foreach ($headers as $i => $header) {
            $assoc[$header] = $row[$i] ?? null;
        }
        return $assoc;
    }

    /**
     * ตรวจสอบว่าแถวมีข้อมูลอย่างน้อย 1 คอลัมน์ที่ไม่ว่าง
     */
    private function rowHasData(array $assoc): bool
    {
        foreach ($assoc as $value) {
            if (!is_null($value) && trim((string) $value) !== '') {
                return true;
            }
        }
        return false;
    }

    /**
     * Validate ข้อมูลของแถว import แต่ละแถว
     * ตรวจสอบ: ชื่อผู้ใช้, อีเมล, รหัสผ่าน, role, ประเภท, สถานะ
     *
     * @return array{valid: bool, errors: string[]}
     */
    private function validateImportRow(array $assoc): array
    {
        // ─── ดึงค่าจากคอลัมน์ (รองรับหลายชื่อคอลัมน์) ──────────
        $roleValue     = $assoc['Role'] ?? $assoc['role'] ?? $assoc['Role_id'] ?? $assoc['role_id'] ?? null;
        $userTypeValue = $assoc['User_type'] ?? $assoc['user_type'] ?? null;
        $statusValue   = $assoc['status'] ?? $assoc['Status'] ?? $assoc['user_status'] ?? null;

        // ─── Validate ชื่อ, อีเมล, รหัสผ่าน ─────────────────────
        $v = Validator::make([
            'User_name'  => $assoc['User_name'] ?? $assoc['user_name'] ?? null,
            'User_Email' => $assoc['User_Email'] ?? $assoc['user_email'] ?? null,
            'password'   => $assoc['password'] ?? $assoc['Password'] ?? $assoc['user_password'] ?? null,
        ], [
            'User_name'  => 'required|string',
            'User_Email' => 'required|email',
            'password'   => 'required|string|min:6',
        ], [
            'User_name.required'  => 'กรุณาระบุชื่อผู้ใช้',
            'User_Email.required' => 'กรุณาระบุอีเมล',
            'User_Email.email'    => 'รูปแบบอีเมลไม่ถูกต้อง',
            'password.required'   => 'กรุณาระบุรหัสผ่าน',
            'password.min'        => 'รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร',
        ]);

        $errors = $v->errors()->all();

        // ─── ตรวจสอบ Role ────────────────────────────────────────
        $roleExists = false;
        if (!empty($roleValue)) {
            $roleExists = is_numeric($roleValue)
                ? Role::where('Role_id', (int) $roleValue)->exists()
                : Role::where('Role_name', $roleValue)->exists();
        }

        if (empty($roleValue)) {
            $errors[] = 'กรุณาระบุ Role';
        } elseif (!$roleExists) {
            $errors[] = 'Role "' . $roleValue . '" ไม่มีในระบบ';
        }

        // ─── ตรวจสอบประเภทผู้ใช้ ─────────────────────────────────
        $validUserTypes = ['internal', 'external'];
        $userTypeValid  = !empty($userTypeValue) && in_array(strtolower(trim($userTypeValue)), $validUserTypes);

        if (empty($userTypeValue)) {
            $errors[] = 'กรุณาระบุประเภทผู้ใช้ (internal/external)';
        } elseif (!$userTypeValid) {
            $errors[] = 'ประเภทผู้ใช้ต้องเป็น internal หรือ external';
        }

        // ─── ตรวจสอบสถานะ ────────────────────────────────────────
        $validStatuses = ['0', '1', 'active', 'inactive', 'เปิดใช้งาน', 'ปิดใช้งาน', 'เปิด', 'ปิด', 'true', 'false'];
        $statusValid   = !is_null($statusValue)
            && in_array(strtolower(trim((string) $statusValue)), $validStatuses);

        if (is_null($statusValue) || trim((string) $statusValue) === '') {
            $errors[] = 'กรุณาระบุสถานะ (0/1)';
        } elseif (!$statusValid) {
            $errors[] = 'สถานะไม่ถูกต้อง (ต้องเป็น 0 หรือ 1)';
        }

        return [
            'valid'  => $v->passes() && $roleExists && $userTypeValid && $statusValid,
            'errors' => $errors,
        ];
    }

    /**
     * จัดการ response กรณี import พบข้อมูลซ้ำ (duplicates)
     *
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    private function handleDuplicateResponse(Request $request, UsersImport $import)
    {
        $duplicateUsers  = $import->getDuplicateUsers();
        $duplicateInFile = $import->getDuplicateInFile();

        // รวม duplicates ทั้งหมด พร้อมระบุ type (database / file)
        $allDuplicates = [];

        foreach ($duplicateUsers as $user) {
            $allDuplicates[] = ['name' => $user['name'], 'row' => $user['row'], 'type' => 'database'];
        }
        foreach ($duplicateInFile as $user) {
            $allDuplicates[] = ['name' => $user['name'], 'row' => $user['row'], 'type' => 'file'];
        }

        $errorMessage = 'พบข้อมูลซ้ำ: ' . count($allDuplicates) . ' รายการ';

        if ($request->expectsJson()) {
            return response()->json([
                'error'             => $errorMessage,
                'error_type'        => 'duplicate',
                'duplicate_users'   => $duplicateUsers,
                'duplicate_in_file' => $duplicateInFile,
                'all_duplicates'    => $allDuplicates
            ], 422);
        }

        return redirect()->route('users')->with('error', $errorMessage);
    }

    /**
     * จัดการ Database error ระหว่าง import (เช่น duplicate entry)
     *
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    private function handleImportDbError(Request $request, \Illuminate\Database\QueryException $e)
    {
        Log::error('Import DB error: ' . $e->getMessage(), ['exception' => $e]);

        // MySQL error 1062 = Duplicate entry
        if ($e->errorInfo[1] == 1062) {
            preg_match("/Duplicate entry '([^']+)'/", $e->getMessage(), $matches);
            $duplicateValue = $matches[1] ?? 'ไม่ทราบ';
            $errorMessage   = "พบข้อมูลซ้ำในระบบ: ชื่อผู้ใช้ \"$duplicateValue\" มีอยู่แล้วในฐานข้อมูล";

            if ($request->expectsJson()) {
                return response()->json([
                    'error'           => $errorMessage,
                    'error_type'      => 'duplicate',
                    'duplicate_users' => [$duplicateValue]
                ], 422);
            }
            return redirect()->route('users')->with('error', $errorMessage);
        }

        return $this->importErrorResponse($request, 'เกิดข้อผิดพลาดขณะนำเข้าข้อมูล กรุณาลองใหม่อีกครั้ง', 500);
    }

    /**
     * สร้าง error response สำหรับ import (รองรับทั้ง JSON และ redirect)
     *
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    private function importErrorResponse(Request $request, string $message, int $statusCode)
    {
        if ($request->expectsJson()) {
            return response()->json(['error' => $message], $statusCode);
        }
        return redirect()->route('users')->with('error', $message);
    }
}
