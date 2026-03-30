<?php

// ประกาศพื้นที่ชื่อ (Namespace) เพื่อจัดกลุ่มคลาสนี้ไว้ใน App\Http\Controllers
// ทำไม: ป้องกันชื่อคลาสซ้ำกัน และจัดระเบียบโครงสร้างโค้ดให้เป็นหมวดหมู่
namespace App\Http\Controllers;

// นำเข้าคลาสต่างๆ ที่จะใช้งานในคอนโทรลเลอร์นี้
// Request: รับข้อมูลจากผู้ใช้ (form data, query parameters, JSON)
use Illuminate\Http\Request;

// DB: ใช้สำหรับการทำงานกับฐานข้อมูลแบบ Transaction (beginTransaction, commit, rollback)
use Illuminate\Support\Facades\DB;

// Model ต่างๆ: เป็นตัวแทนของตารางในฐานข้อมูล ใช้สำหรับดึงและบันทึกข้อมูล
use App\Models\Form;      // ตาราง Form: เก็บข้อมูลแบบฟอร์ม/แบบประเมิน
use App\Models\Answer;    // ตาราง Answer: เก็บคำตอบของแต่ละคำถาม
use App\Models\Role;      // ตาราง Role: เก็บข้อมูลบทบาทผู้ใช้ (เช่น นักศึกษา, อาจารย์)
use App\Models\Response as ResponseModel; // ตาราง Response: เก็บการตอบกลับแต่ละครั้ง (แต่ละชุดคำตอบ)
use App\Models\User;      // ตาราง User: เก็บข้อมูลผู้ใช้

// Facades ต่างๆ: เป็นตัวช่วยเข้าถึงฟีเจอร์ของ Laravel แบบง่าย
use Illuminate\Support\Facades\Auth;  // Auth: จัดการเรื่องการล็อกอิน/ตรวจสอบผู้ใช้
use Illuminate\Support\Facades\Log;   // Log: บันทึกข้อความลงไฟล์ log เพื่อติดตามปัญหา
use Illuminate\Support\Facades\Hash;  // Hash: เข้ารหัสรหัสผ่าน (ไม่ได้ใช้ในไฟล์นี้แต่นำเข้าไว้)
use Illuminate\Support\Str;            // Str: ฟังก์ชันช่วยเหลือเกี่ยวกับสตริง (เช่น random())
use Carbon\Carbon;                      // Carbon: จัดการวันที่และเวลาแบบละเอียด (timezone, format)
use Illuminate\Support\Facades\Http; // สำหรับส่ง HTTP requests (เช่น เช็คสถานะการลงทะเบียนจากระบบภายนอก)
use Illuminate\Support\Facades\Cache;
use App\Http\Controllers\TrainingAccessController; // สำหรับตรวจสอบการเข้าถึงแบบฟอร์มผ่านระบบฝึกอบรมภายนอก

/**
 * SurveyController - คอนโทรลเลอร์หลักสำหรับจัดการแบบฟอร์ม/แบบประเมิน
 *
 * คืออะไร: คลาสนี้ทำหน้าที่เป็นสมองในการควบคุมการทำงานของระบบแบบฟอร์ม
 *          รับคำสั่งจากผู้ใช้ผ่าน HTTP Request แล้วประมวลผลและส่งข้อมูลกลับไป
 *
 * ทำไม: แยกโค้ดที่จัดการ business logic ออกจาก view (หน้าแสดงผล)
 *       ทำให้โค้ดเป็นระเบียบและบำรุงรักษางได้ง่าย (MVC Pattern)
 *
 * หน้าที่หลัก:
 * - สร้างแบบฟอร์มใหม่ (create, store)
 * - แสดงรายการแบบฟอร์ม (list)
 * - แสดงหน้ากรอกแบบฟอร์ม (take)
 * - รับคำตอบและบันทึก (submit)
 * - แสดงหน้าแจ้งเตือนต่างๆ (accept, rolealert)
 */
class SurveyController extends Controller
{
    // ========================================
    // ตัวแปรระดับคลาส (Protected Properties)
    // ========================================
    // คืออะไร: ตัวแปรเหล่านี้เก็บข้อมูลที่ใช้ร่วมกันในทุกเมธอดของคำขอเดียวกัน
    // ทำไม: ลดการเขียนโค้ดซ้ำ และทำให้การส่งผ่านข้อมูลระหว่างเมธอดง่ายขึ้น
    //       เมื่อเรียก initRequestContext() ครั้งเดียว ตัวแปรเหล่านี้จะพร้อมใช้งาน

    /**
     * @var Form|null $currentForm
     * เก็บอ็อบเจ็กต์ของแบบฟอร์มที่กำลังทำงานด้วย
     * ประโยชน์: ไม่ต้อง query ฐานข้อมูลซ้ำหลายครั้งในคำขอเดียวกัน
     */
    protected $currentForm = null;

    /**
     * @var string|null $currentUuid
     * เก็บ UUID (รหัสเฉพาะ) ของแบบฟอร์ม เช่น "abc123def456"
     * ประโยชน์: ใช้อ้างอิงแบบฟอร์มในลิงก์ (URL) แทนการใช้ ID ตัวเลข เพื่อความปลอดภัย
     */
    protected $currentUuid = null;

    /**
     * @var int|null $currentFormId
     * เก็บ Form_id (หมายเลข) ของแบบฟอร์มที่ผู้ใช้ส่งล่าสุด (มาจาก session)
     * ประโยชน์: ช่วยจำว่าผู้ใช้ที่ไม่ได้ล็อกอิน (guest) เพิ่งส่งฟอร์มไหนไป
     */
    protected $currentFormId = null;

    /**
     * @var int|null $currentUserId
     * เก็บ User_id ของผู้ใช้ที่ล็อกอินอยู่ (null ถ้าเป็น guest)
     * ประโยชน์: รู้ว่าใครกำลังใช้งานระบบ เพื่อบันทึกประวัติและตรวจสอบสิทธิ์
     */
    protected $currentUserId = null;

    /**
     * @var Carbon $nowLocal
     * เก็บเวลาปัจจุบันในเขตเวลาประเทศไทย (Asia/Bangkok)
     * ประโยชน์: ใช้เป็นมาตรฐานเวลาเดียวกันทั้งคำขอ ไม่ต้องเรียก now() หลายครั้ง
     *          และแน่ใจว่าเวลาที่บันทึกตรงกับเขตเวลาที่ผู้ใช้เห็น (ไม่ใช่เวลา UTC หรือเวลาเซิร์ฟเวอร์)
     */

    /**
     * initRequestContext
     * คำอธิบายสั้น ๆ (ไทย):
     * - เตรียมค่าที่มักจะใช้ร่วมกันในคำขอ เช่น uuid, form id, user id และเวลา
     * - โหลด `Form` ให้ถ้าเจอ uuid หรือ session เพื่อเรียกใช้ซ้ำในเมธอดต่าง ๆ
     * ใช้เมื่อเริ่มต้นเมธอดที่ต้องการสถานะร่วมของคำขอ
     */
    private function initRequestContext(\Illuminate\Http\Request $request, $uuid = null)
    {
        // หาที่มา uuid ตามลำดับ: พาราม (param) -> route -> query
        // หมายเหตุ: ใช้ลำดับความสำคัญแบบสั้น เพื่อหลีกเลี่ยงการ query ฟอร์มผิดตัวเมื่อมีหลายแหล่ง
        $this->currentUuid = $uuid ?: $request->route('uuid') ?? $request->query('uuid') ?? null;

        // ดึง Form_id ล่าสุดจาก session (ใช้เมื่อ guest ส่งฟอร์มแล้วจะเก็บไว้เพื่อตรวจสอบ)
        $this->currentFormId = $request->session()->get('last_submitted_form') ?? null;

        // กำหนด user id หากผู้ใช้ล็อกอิน (null ถ้า guest)
        $this->currentUserId = Auth::check() ? Auth::user()->User_id : null;

        // เวลาในเขตประเทศไทย เก็บไว้เป็นค่าเดียวสำหรับคำขอนี้
        $this->nowLocal = Carbon::now('Asia/Bangkok');

        // พยายามโหลดแบบฟอร์มจาก uuid หรือ session form id (ถ้ามี)
        try {
            if ($this->currentUuid) {
                $this->currentForm = Form::where('Form_uuid', $this->currentUuid)->first();
            } elseif ($this->currentFormId) {
                $this->currentForm = Form::find($this->currentFormId);
            } else {
                $this->currentForm = null;
            }
        } catch (\Exception $e) {
            // ถ้าเกิดข้อผิดพลาด ให้ตั้งเป็น null และให้เมธอดเรียกใช้งานต่อได้
            $this->currentForm = null;
        }

        return $this;
    }
    /**
     * ensureFormStatusUpToDate - อัปเดตสถานะของแบบฟอร์มให้เป็นปัจจุบัน
     *
     * คืออะไร: ตรวจสอบและอัปเดตสถานะฟอร์มอัตโนมัติตามเงื่อนไข เช่น ถึงวันสิ้นสุด
     *          หรือครบขีดจำกัดผู้ตอบ หรือถึงวันเริ่มต้น
     *
     * ทำไม: เพื่อให้สถานะในฐานข้อมูลสอดคล้องกับเงื่อนไขเวลาและจำนวนผู้ตอบ
     *       ไม่ต้องให้ผู้สร้างฟอร์มมาดำเนินการด้วยตนเอง
     *
     * คืนค่า: array ที่มีข้อมูลสถิติ เช่น จำนวนผู้ตอบ (participantsCount), ขีดจำกัด (limit)
     * และธงบอกว่าสถานะถูกปิดเพราะอะไร (closedByLimit, closedByTime)
     */
    private function ensureFormStatusUpToDate($form)
    {
        // ไม่อัปเดตสถานะอัตโนมัติถ้าเป็นแบบร่าง (status = 3)
        $currentStatus = (int)($form->Form_status ?? 0);
        if ($currentStatus === 3) {
            // คืนค่าสถิติพื้นฐานโดยไม่ปรับสถานะ
            try {
                $participantsCount = ResponseModel::where('Form_id', $form->Form_id)->count(); // อาจแพง: ใช้ count() ตรง ๆ เพื่อความถูกต้อง
            } catch (\Exception $e) {
                $participantsCount = $form->Form_view_count ?? 0;
            }
            $limit = intval($form->Form_limit ?? 0);
            return [
                'participantsCount' => $participantsCount,
                'limit' => $limit,
                'closedByLimit' => false,
                'closedByTime' => false,
            ];
        }

        try {
            $participantsCount = ResponseModel::where('Form_id', $form->Form_id)->count();
        } catch (\Exception $e) {
            $participantsCount = $form->Form_view_count ?? 0;
        }

        $limit = intval($form->Form_limit ?? 0);

        // ใช้เวลาในเขตประเทศไทยเป็นมาตรฐานสำหรับการเปรียบเทียบ
        // เพราะข้อมูลวันที่ใน DB เก็บเป็นเวลาท้องถิ่น (Asia/Bangkok)
        $nowLocal = Carbon::now('Asia/Bangkok');
        // ปิดเพราะครบขีดจำกัดหรือไม่ (true = ปิดเพราะครบจำนวน)
        $closedByLimit = ($limit > 0) && ($participantsCount >= $limit);
        // ปิดเพราะเลยวันสิ้นสุดหรือไม่ (จะกำหนดค่าต่อไป)
        $closedByTime = false;
        if (!empty($form->Form_end_date)) {
            try {
                // อ่านค่า “ดิบ” จาก attributes เพื่อเลี่ยง accessor/mutator ที่อาจแปลงค่า
                $rawEnd = $form->getAttributes()['Form_end_date'] ?? $form->Form_end_date;
                $end = Carbon::parse($rawEnd, 'Asia/Bangkok')->timezone('Asia/Bangkok'); // บังคับ timezone ให้ตรงกัน
                $closedByTime = $end->lte($nowLocal); // ปิดเมื่อถึงหรือเลยเวลาสิ้นสุด
            } catch (\Exception $e) {
                $closedByTime = false;
            }
        }

        // ตรวจสอบวันเริ่มต้นของฟอร์ม (เพื่อเปิดอัตโนมัติเมื่อถึงเวลา)
        // ถ้าไม่ได้กำหนดวันเริ่มต้น ให้ถือว่าเปิดอยู่แล้ว (เปิดทันที)
        $openedByStart = true;
        if (!empty($form->Form_start_date)) {
            try {
                $rawStart = $form->getAttributes()['Form_start_date'] ?? $form->Form_start_date;
                $start = Carbon::parse($rawStart, 'Asia/Bangkok')->timezone('Asia/Bangkok');
                // ถ้าวันเริ่มต้น <= เวลาปัจจุบัน แปลว่าถึงเวลาเปิดแล้ว
                $openedByStart = $start->lte($nowLocal);
            } catch (\Exception $e) {
                // หากมีปัญหา parsing ให้ถือว่าไม่เปิดตาม start
                $openedByStart = false;
            }
        }

        // บันทึกการเปลี่ยนแปลงสถานะลงฐานข้อมูล (เปิดอัตโนมัติ / ปิดอัตโนมัติ)
        try {
            // เปิดฟอร์มอัตโนมัติเมื่อถึงเวลาที่กำหนด และยังไม่ปิดเพราะเหตุอื่น
            // เงื่อนไข: (ถึงเวลาเริ่ม) AND (ไม่ปิดจากจำนวน/เวลา) AND (ยังไม่ active)
            if ($openedByStart && !($closedByLimit || $closedByTime) && ((int)($form->Form_status ?? 0) !== 1)) {
                $form->Form_status = 1; // 1 = active (เปิดรับคำตอบ)
                $form->save();
            }

            // ปิดฟอร์มอัตโนมัติเมื่อครบขีดจำกัดหรือเลยวันสิ้นสุด และฟอร์มกำลังเปิดอยู่
            // เงื่อนไข: (ครบจำนวน OR เลยเวลา) AND (ปัจจุบันยังเปิดอยู่)
            if (($closedByLimit || $closedByTime) && ((int)($form->Form_status ?? 0) === 1)) {
                $form->Form_status = 0; // 0 = inactive (ปิดรับคำตอบ)
                $form->save();
            }
        } catch (\Exception $e) {
            // ถ้าบันทึกไม่สำเร็จ ให้บันทึก log เท่านั้น แต่ไม่หยุดการทำงานของระบบ
            Log::warning('Failed to update form status for closure/activation: ' . $e->getMessage());
        }

        return [
            'participantsCount' => $participantsCount,
            'limit' => $limit,
            'closedByLimit' => $closedByLimit,
            'closedByTime' => $closedByTime,
        ];
    }

    /**
     * สร้างหน้า Builder เพื่อออกแบบแบบประเมินใหม่
     * คืออะไร: แสดงหน้า Create-survey สำหรับผู้ดูแล/ผู้สร้างแบบประเมิน
     * ทำไม: ให้ผู้ใช้เริ่มสร้างแบบฟอร์มจากศูนย์โดยไม่ต้องมีข้อมูลเดิม
     */
    public function create()
    {

        return view('Form/Create-survey');
    }

    /**
     * แสดงหน้าแจ้งผลหลังส่งสำเร็จ/ปิดแบบฟอร์ม/ยังไม่เริ่ม หรือกรณีสิทธิ์ไม่พอ
     * คืออะไร: ตัดสินใจแสดง Alert แบบต่าง ๆ ตามสถานะฟอร์มและบริบทของผู้ใช้
     * ทำไม: รวมเงื่อนไขหลายกรณีไว้ที่เดียว เพื่อให้ UX สอดคล้องกัน
     */
    public function accept(\Illuminate\Http\Request $request, $uuid = null)
    {
        // เรียก helper เตรียมค่าร่วมของคำขอ (uuid, form id, user id, เวลา และ form ที่โหลดไว้)
        $this->initRequestContext($request, $uuid);

        // สร้างตัวแปรท้องถิ่นจาก property ของคลาสเพื่อความสะดวก
        // ทำไม: ทำให้โค้ดอ่านง่ายขึ้นและยังคงเข้ากับโค้ดเดิมที่อาจใช้ตัวแปรเหล่านี้
        $uuid = $this->currentUuid;
        $formId = $this->currentFormId;

        // บันทึกข้อมูลเบื้องต้นลง log เพื่อตรวจสอบการเรียกใช้งาน (ช่วย debug ได้)
        try {
            Log::info('accept() called', [
                'param_uuid' => $uuid,
                'route_uuid' => $request->route('uuid'),
                'query_uuid' => $request->query('uuid'),
                'session_last_submitted' => $formId,
            ]);
        } catch (\Exception $e) {
            // ถ้าบันทึก log ไม่สำเร็จ ไม่ให้กระทบการทำงานหลักของฟังก์ชัน
        }

        // ถ้าไม่พบทั้ง UUID และ Form ID แปลว่าไม่รู้ว่าจะอ้างอิงฟอร์มใด
        // ดังนั้นให้ redirect ไปยังหน้าแจ้งเตือนสิทธิ์ (หรือคำแนะนำ) แทน
        if (!$uuid && !$formId) {
            return redirect()->route('rolealert');
        }

        // ดึงข้อมูลฟอร์มโดยใช้ UUID หรือ Form ID ที่เก็บใน session (ถ้ามี)
        $form = $this->currentForm;
        if (!$form) {
            if ($uuid) {
                $form = Form::where('Form_uuid', $uuid)->first();
            } else {
                $form = Form::find($formId);
            }
        }
        if ($form) {
            try {
                $this->ensureFormStatusUpToDate($form);
            } catch (\Exception $e) {
                Log::warning('Failed to refresh form status in accept(): ' . $e->getMessage());
            }
            // กรณีฟอร์มปิด (สถานะไม่ใช่ active) ให้ตัดสินใจจะแสดงหน้าอะไร
            // - แสดง 'accept' เมื่อผู้ใช้/session นี้เพิ่งส่งฟอร์มนี้จริงๆ
            // - แสดง 'disabled' เมื่อฟอร์มถูกปิดและผู้ใช้ไม่ได้เพิ่งส่ง
            if (((int)($form->Form_status ?? 0) !== 1)) {
                $hasSubmitted = false;
                try {
                    if (Auth::check()) {
                        $hasSubmitted = ResponseModel::where('Form_id', $form->Form_id)
                            ->where('User_id', Auth::user()->User_id)
                            ->exists(); // ผู้ใช้ที่ล็อกอิน: เคยมี response ในฟอร์มนี้หรือไม่
                    } else {
                        $last = $request->session()->get('last_submitted_form');
                        $hasSubmitted = ($last && $last == $form->Form_id); // guest: อาศัย session ล่าสุดที่เพิ่งส่ง
                    }
                } catch (\Exception $e) {
                    $hasSubmitted = false;
                }

                if ($hasSubmitted) {
                    return view('Form.AlertPage.Alert', ['variant' => 'accept', 'form' => $form]);
                }

                return view('Form.AlertPage.Alert', ['variant' => 'disabled', 'form' => $form]);
            }
        }

        // ตรวจสอบการจำกัดตามบทบาท (Role) สำหรับหน้า accept
        // คืออะไร: ถ้าฟอร์มถูกกำหนดให้เฉพาะบทบาทบางบทบาท คนที่ไม่ได้มีบทบาทตรงกัน
        //           จะถูกส่งไปยังหน้าแจ้งสิทธิ์ (rolealert) แทนที่จะเห็นหน้า overview/accept
        $formUuid = $form ? $form->Form_uuid : $uuid;
        try {
            $assignedRoles = $form ? $form->roles->pluck('Role_id')->map(fn($v) => intval($v))->toArray() : [];
        } catch (\Exception $e) {
            $assignedRoles = [];
        }
        if (!empty($assignedRoles)) {
            if (!Auth::check()) {
                return redirect()->route('rolealert', ['uuid' => $formUuid]);
            }
            $userRoleId = intval(Auth::user()->Role_id ?? 0);
            if ($userRoleId === 0 || !in_array($userRoleId, $assignedRoles, true)) {
                return redirect()->route('rolealert', ['uuid' => $formUuid]);
            }
        }

        // ถ้าผู้ใช้ล็อกอิน: อนุญาตให้ดูหน้า accept ได้ก็ต่อเมื่อผู้ใช้คนนั้นมีคำตอบสำหรับฟอร์มนี้
        if (Auth::check()) {
            $userId = Auth::user()->User_id;
            $completed = ResponseModel::where('Form_id', $form->Form_id)
                ->where('User_id', $userId)
                ->exists();
            if (!$completed) {
                return redirect()->route('rolealert', ['uuid' => $formUuid]);
            }
        } else {
            // สำหรับผู้เยี่ยมชม (guest): อนุญาตให้ดูหน้า accept ได้เมื่อ session บอกว่าพึ่งส่งฟอร์มนี้
            $last = $request->session()->get('last_submitted_form');
            if (!$last || $last != $form->Form_id) {
                return redirect()->route('rolealert', ['uuid' => $formUuid]);
            }
        }

        return view('Form.AlertPage.Alert', ['variant' => 'accept', 'form' => $form]);
    }


    /**
     * แสดงรายการแบบประเมินทั้งหมดของผู้ใช้ตามสิทธิ์ พร้อมสรุปสถิติและตัวกรอง
     * คืออะไร: ดึงฟอร์มจากฐานข้อมูล, คำนวนค่าสถานะ/จำนวนผู้ร่วม, และส่งไปหน้า List
     * ทำไม: ให้หน้ารายการสามารถแสดงข้อมูลที่พร้อมใช้งานได้ทันทีโดยไม่ต้องประมวลผลใน Blade
     */
    public function list(\Illuminate\Http\Request $request)
    {
        // เรียก helper เพื่อเตรียมค่าร่วมก่อนทำงานกับรายการฟอร์ม
        $this->initRequestContext($request);
        // โหลดรายการฟอร์มจากฐานข้อมูล และเตรียมข้อมูลให้ตรงกับที่ view ต้องการ
        // คืออะไร: ดึงฟอร์มพร้อมความสัมพันธ์ (เช่น ผู้สร้าง) แล้วจัดรูปแบบฟิลด์
        // ทำไม: เพื่อให้หน้าจอ (Blade) ได้ข้อมูลที่เรียบง่ายและพร้อมแสดงผล
        try {
            $query = Form::with('user');
            $currentUser = Auth::user();
            $currentUserRoleId = intval(optional($currentUser)->Role_id ?? 0);
            // หมายเหตุการกำหนดสิทธิ์มุมมอง: ในดีพลอยนี้กำหนดให้ทั้ง Admin และ Super Admin เห็นเฉพาะฟอร์มของตัวเอง
            // หากต้องการให้ Super Admin เห็นทั้งหมด ให้ลบเงื่อนไข Role_id === 1 ออก
            if ($currentUser && ($currentUserRoleId === 2 || $currentUserRoleId === 1)) {
                $query->where('User_id', $currentUser->User_id);
            }

            // การกรองผลลัพธ์: เจ้าของ, สถานะ และการค้นหาด้วยข้อความ
            $filter = $request->query('filter');
            if ($filter === 'mine' && \Illuminate\Support\Facades\Auth::check()) {
                $query->where('User_id', \Illuminate\Support\Facades\Auth::user()->User_id);
            }

            // ตัวกรองสถานะ (ค่าเชิงความหมาย: active = เปิด, pending = ร่าง/รอ, inactive = ปิด)
            $statusFilter = $request->query('status');
            if ($statusFilter) {
                $sf = strtolower($statusFilter);
                if ($sf === 'active') {
                    $query->where('Form_status', 1);
                } elseif ($sf === 'pending') {
                    // Treat 2 as pending
                    $query->where('Form_status', 2);
                } elseif ($sf === 'draft') {
                    // Treat 3 as draft
                    $query->where('Form_status', 3);
                } elseif ($sf === 'inactive') {
                    $query->whereNotIn('Form_status', [1, 2, 3]);
                }
            }

            // การค้นหาด้วยข้อความ: ค้นหาตามชื่อแบบฟอร์มหรือชื่อเจ้าของ
            $search = trim((string) $request->query('q', ''));
            if ($search !== '') {
                $term = '%' . str_replace('%', '\\%', $search) . '%';
                $query->where(function ($q) use ($term) {
                    $q->where('Form_name', 'like', $term)
                        ->orWhereHas('user', function ($uq) use ($term) {
                            $uq->where('User_name', 'like', $term);
                        });
                });
            }
            // กรองตามวันที่สร้างแบบประเมิน (ช่วงวันที่)
            $createdFrom = $request->query('created_from');
            if (!empty($createdFrom)) {
                try {
                    $dt = Carbon::parse($createdFrom, 'Asia/Bangkok')->startOfDay()->timezone('Asia/Bangkok');
                    $query->where('Form_create_at', '>=', $dt->format('Y-m-d H:i:s'));
                } catch (\Exception $e) {
                    // ignore parse error
                }
            }
            $createdTo = $request->query('created_to');
            if (!empty($createdTo)) {
                try {
                    $dt = Carbon::parse($createdTo, 'Asia/Bangkok')->endOfDay()->timezone('Asia/Bangkok');
                    $query->where('Form_create_at', '<=', $dt->format('Y-m-d H:i:s'));
                } catch (\Exception $e) {
                    // ignore parse error
                }
            }
            // การเรียงลำดับผลลัพธ์ (sort)
            $sort = $request->query('sort');

            // คำนวนสถิติก่อนการแบ่งหน้า (pagination)
            // คืออะไร: ทำสำเนาของ query ปัจจุบันเพื่อคำนวนตัวเลขสรุป (total, active, pending, inactive)
            // ทำไม: เราต้องการให้ตัวเลขสรุปสะท้อนชุดข้อมูลที่ถูกกรองอยู่ (เช่น ถ้ากรองเป็น "active"
            //       ตัวเลข Active ควรแสดงค่าที่กรองแล้ว ไม่ใช่ค่าทั้งหมดใน DB)
            $statsQuery = $query->clone(); // ใช้ clone() เพื่อไม่กระทบ query หลักก่อน paginate

            $statusStats = $statsQuery->select([])->selectRaw('
                count(*) as total,
                sum(case when Form_status = 1 then 1 else 0 end) as active,
                sum(case when Form_status = 2 then 1 else 0 end) as pending,
                sum(case when Form_status = 3 then 1 else 0 end) as draft,
                sum(case when Form_status != 1 and Form_status != 2 and Form_status != 3 then 1 else 0 end) as inactive
            ')->first();

            // หลังจากคำนวนสถิติ ให้เพิ่มนับจำนวน responses เพื่อใช้เรียงลำดับตามผู้ร่วมได้
            $query = $query->withCount('responses'); // เพิ่มคอลัมน์ responses_count สำหรับเรียงตามจำนวนผู้ร่วม

            // นำการเรียงลำดับมาใช้ตอนนี้ (หลังจากมี `responses_count`)
            if ($sort === 'participants') {
                $query->orderBy('responses_count', 'desc')->orderBy('Form_create_at', 'desc');
            } elseif ($sort === 'newest' || !$sort) {
                $query->orderBy('Form_create_at', 'desc');
            } elseif ($sort === 'oldest') {
                $query->orderBy('Form_create_at', 'asc');
            } else {
                $query->orderBy('Form_create_at', 'desc');
            }

            $perPage = $request->input('per_page', 12);
            $forms = $query->paginate($perPage)->withQueryString();

            // แปลงแต่ละ Model เป็นวัตถุเรียบง่ายที่หน้า view จะใช้งาน (title, dates, counts ฯลฯ)
            $surveys = $forms->through(function ($f) {
                $user = $f->user;
                // Blade (view) คาดหวังว่าจะหา owner เป็น $survey->owner->name หรือ $survey->owner_name
                $ownerName = optional($user)->User_name ?? null;
                $ownerObj = $ownerName ? (object) ['name' => $ownerName] : null;

                // อัปเดตสถานะฟอร์มหากถึงวันหมดอายุหรือครบขีดจำกัดผู้ตอบ
                // คืออะไร: เรียกเมธอดตรวจสอบสถานะ และนำข้อมูลจำนวนผู้ร่วม/ขีดจำกัดมาใช้
                // ทำไม: เพื่อให้ข้อมูลที่แสดง (สถานะ/จำนวนผู้ร่วม) เป็นปัจจุบัน
                $meta = $this->ensureFormStatusUpToDate($f);
                $participantsCount = $meta['participantsCount'] ?? ($f->Form_view_count ?? 0);
                $limitVal = $meta['limit'] ?? ($f->Form_limit ?? 0);

                // แปลงค่าเลขใน Form_status ให้เป็นสตริงสถานะที่หน้า view ใช้
                $status = 'inactive';
                if (isset($f->Form_status)) {
                    // 1 = active, 2 = pending, 3 = draft, anything else = inactive
                    if ((int) $f->Form_status === 1) $status = 'active';
                    elseif ((int) $f->Form_status === 2) $status = 'pending';
                    elseif ((int) $f->Form_status === 3) $status = 'draft';
                    else $status = 'inactive';
                }

                // เตรียมวันที่ให้แสดงเป็นเวลาในเขตประเทศไทย
                $displayStart = null;
                if (!empty($f->Form_start_date)) {
                    try {
                        $raw = $f->getAttributes()['Form_start_date'] ?? $f->Form_start_date;
                        $dt = Carbon::parse($raw, 'Asia/Bangkok')->timezone('Asia/Bangkok');
                        // แปลงเดือนเป็นภาษาไทย + แปลง ค.ศ. → พ.ศ. (+543)
                        $thaiMonths = [1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม', 4 => 'เมษายน', 5 => 'พฤษภาคม', 6 => 'มิถุนายน', 7 => 'กรกฎาคม', 8 => 'สิงหาคม', 9 => 'กันยายน', 10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม'];
                        $displayStart = $dt->format('d') . ' ' . ($thaiMonths[$dt->month] ?? '') . ' ' . ($dt->year + 543) . ' ' . $dt->format('H:i');
                    } catch (\Exception $e) {
                        $displayStart = $f->Form_start_date;
                    }
                }

                $displayCreated = null;
                if (!empty($f->Form_create_at)) {
                    try {
                        $raw = $f->getAttributes()['Form_create_at'] ?? $f->Form_create_at;
                        $dt = Carbon::parse($raw, 'Asia/Bangkok')->timezone('Asia/Bangkok'); // บังคับ timezone ให้คงรูป
                        $thaiMonths = [1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม', 4 => 'เมษายน', 5 => 'พฤษภาคม', 6 => 'มิถุนายน', 7 => 'กรกฎาคม', 8 => 'สิงหาคม', 9 => 'กันยายน', 10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม'];
                        $displayCreated = $dt->format('d') . ' ' . ($thaiMonths[$dt->month] ?? '') . ' ' . ($dt->year + 543) . ' ' . $dt->format('H:i');
                    } catch (\Exception $e) {
                        $displayCreated = $f->Form_create_at;
                    }
                }

                $displayEnd = null;
                if (!empty($f->Form_end_date)) {
                    try {
                        $raw = $f->getAttributes()['Form_end_date'] ?? $f->Form_end_date;
                        $dt = Carbon::parse($raw, 'Asia/Bangkok')->timezone('Asia/Bangkok'); // คง time zone เดียวกัน
                        $thaiMonths = [1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม', 4 => 'เมษายน', 5 => 'พฤษภาคม', 6 => 'มิถุนายน', 7 => 'กรกฎาคม', 8 => 'สิงหาคม', 9 => 'กันยายน', 10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม'];
                        $displayEnd = $dt->format('d') . ' ' . ($thaiMonths[$dt->month] ?? '') . ' ' . ($dt->year + 543) . ' ' . $dt->format('H:i');
                    } catch (\Exception $e) {
                        $displayEnd = $f->Form_end_date;
                    }
                }

                $arr = [
                    'id' => $f->Form_id,
                    'Form_uuid' => $f->Form_uuid,
                    'title' => $f->Form_name,
                    'status' => $status,
                    // ถ้ามี start_date ให้ใช้ ถ้าไม่มีให้ใช้ created_at แทน
                    'start_date' => $displayStart ?? $displayCreated ?? '-',
                    'created_at' => $displayCreated ?? '-',
                    'end_date' => $displayEnd ?? '-',
                    'participants_count' => $participantsCount,
                    'limit' => $limitVal,
                    'owner' => $ownerObj,
                    'owner_name' => $ownerName,
                    // รูปหัวเรื่องจาก theme.headImageUrl ถ้ามี
                    'image_url' => (function($json){
                        try {
                            if (is_array($json)) {
                                $u = (string)($json['theme']['headImageUrl'] ?? '');
                                $u = trim($u);
                                return $u !== '' ? $u : null;
                            }
                        } catch (\Exception $e) {}
                        return null;
                    })($f->Form_json),
                ];
                return (object) $arr;
            });
        } catch (\Exception $e) {
            // หากฐานข้อมูลไม่สามารถใช้งาน ให้ส่งคอลเล็กชันว่างและบันทึกข้อผิดพลาด
            Log::error('Failed to load forms: ' . $e->getMessage());
            $surveys = collect([]);
        }

        return view('Form/List-survey', [
            'surveys' => $surveys,
            'total' => $statusStats->total ?? 0,
            'activeCount' => $statusStats->active ?? 0,
            'pendingCount' => $statusStats->pending ?? 0,
            'draftCount' => $statusStats->draft ?? 0,
            'inactiveCount' => $statusStats->inactive ?? 0
        ]);
    }

    /**
     * บันทึกแบบประเมินที่ออกแบบแล้วลงฐานข้อมูล (เฉพาะฟิลด์จำเป็นพื้นฐาน)
     * คืออะไร: รับ payload จาก frontend แล้วบันทึกข้อมูลโครงสร้างแบบประเมินเป็น JSON
     * ทำไม: ให้ผู้ใช้สามารถบันทึกแบบประเมินที่สร้างด้วยตัวสร้างฟอร์ม (builder)
     */
    public function store(Request $request)
    {
        // เตรียมค่าร่วมก่อนบันทึกฟอร์ม
        $this->initRequestContext($request);
        $payload = $request->json()->all();

        $title = $payload['title'] ?? ($request->input('title') ?? 'Untitled Survey');
        $description = $payload['description'] ?? ($request->input('description') ?? '');
        $pages = $payload['pages'] ?? ($request->input('pages') ?? null);
        $elements = $payload['elements'] ?? ($request->input('elements') ?? null);
        $theme = $payload['theme'] ?? ($request->input('theme') ?? null);

        // ประกอบโครงสร้าง JSON ที่จะเก็บในคอลัมน์ `Form_json`
        // คืออะไร: สร้างอาร์เรย์โครงสร้างของแบบประเมิน (title, description, pages, elements)
        // ทำไม: เก็บข้อมูลโครงสร้างของแบบประเมินในรูป JSON เพื่อให้ดึงมาใช้บนหน้าแก้ไข/กรอกได้
        $formJson = [
            'title' => $title,
            'description' => $description,
            'pages' => $pages,
            'elements' => $elements,
            'theme' => is_array($theme) ? [
                // บังคับเป็น HEX ตัวพิมพ์ใหญ่ เพื่อความสม่ำเสมอฝั่ง client
                'primary' => strtoupper((string)($theme['primary'] ?? '#FFBB00')),
                'secondary' => strtoupper((string)($theme['secondary'] ?? '#FFFFFF')),
                'third' => strtoupper((string)($theme['third'] ?? '#1F60E3')),
                'bgSoft' => strtoupper((string)($theme['bgSoft'] ?? '#EEEEEE')),
                'headImageUrl' => isset($theme['headImageUrl']) ? (string)$theme['headImageUrl'] : null,
            ] : null,
        ];

        // การตรวจสอบความถูกต้อง (validation): ตรวจสอบชื่อแบบประเมินและมีคำถามอย่างน้อยหนึ่งข้อ
        // คืออะไร: หากไม่มีหัวข้อหรือตรวจพบว่าจำนวนคำถามน้อยกว่าหนึ่ง จะส่งข้อผิดพลาดกลับ
        // ทำไม: ป้องกันการบันทึกแบบฟอร์มเปล่าหรือไม่มีคำถาม
        if (trim((string)$title) === '') {
            return response()->json([
                'error' => 'Title is required',
                'message' => 'กรุณาใส่ชื่อแบบประเมิน'
            ], 422);
        }

        // ฟังก์ชันช่วยเดินโครงสร้าง (walk elements/pages) เพื่อคำนวนจำนวนคำถามและตรวจหาแค่ป้ายชื่อว่าง
        // คืออะไร: ฟังก์ชันรีเคอร์ซีฟที่จะเดินตรวจใน `pages` และ `elements` ต่าง ๆ
        // ทำไม: เราต้องยืนยันว่ามีคำถามจริง และไม่มีคำถามที่ไม่มีป้ายชื่อ
        $totalQuestions = 0;
        $unlabeledQuestions = 0;

        $walkElements = function ($els) use (&$walkElements, &$totalQuestions, &$unlabeledQuestions) {
            if (!is_array($els)) return;
            foreach ($els as $el) {
                if (!is_array($el) && !is_object($el)) continue;
                $e = is_array($el) ? $el : (array) $el;

                $type = $e['type'] ?? $e['Type'] ?? null;
                $isHeading = $e['isHeading'] ?? $e['is_heading'] ?? false;
                $displayOnly = $e['displayOnly'] ?? $e['display_only'] ?? false;

                // Panel templates: ให้ถือ `templateElements` เป็นคำถามด้วย (แปลงเป็นรายการคำถาม)
                // คืออะไร: paneldynamic อาจมีเทมเพลตภายใน ซึ่งต้องนับเป็นคำถามเช่นกัน
                // ทำไม: เพื่อให้คำถามภายใน panel ถูกนับและตรวจสอบเช่นเดียวกับคำถามปกติ
                if ($type === 'paneldynamic') {
                    $tpl = $e['templateElements'] ?? $e['template_elements'] ?? [];
                    $walkElements($tpl);
                    continue;
                }

                // ข้ามส่วนหัว (headings) และองค์ประกอบที่เป็นแค่การแสดงผล (display-only)
                // คืออะไร: องค์ประกอบที่ไม่ใช่คำถามจริง เช่น หัวข้อหรือข้อความอธิบาย ไม่ถูกนับ
                // ทำไม: ไม่ต้องการให้องค์ประกอบเหล่านี้ถือเป็นคำถาม
                if ($isHeading || $displayOnly) continue;

                // นับเป็นคำถามหนึ่งข้อ
                $totalQuestions++;

                $label = trim((string)($e['label'] ?? $e['Label'] ?? ''));
                if ($label === '') $unlabeledQuestions++;
            }
        };

        // เดินตรวจ `pages` หากมี มิฉะนั้นตรวจ `elements` ชั้นบนสุด
        // คืออะไร: รองรับโครงสร้างทั้งแบบหลายหน้าและแบบหน้าเดียว
        // ทำไม: เพื่อให้การตรวจสอบคำถามทำงานกับทั้งสองรูปแบบข้อมูล
        if (!empty($formJson['pages']) && is_array($formJson['pages'])) {
            foreach ($formJson['pages'] as $p) {
                $els = $p['elements'] ?? $p['Elements'] ?? [];
                $walkElements($els);
            }
        } else {
            $walkElements($formJson['elements'] ?? []);
        }

        if ($totalQuestions < 1) {
            return response()->json([
                'error' => 'No questions',
                'message' => 'ต้องมีคำถามอย่างน้อย 1 ข้อ'
            ], 422);
        }

        if ($unlabeledQuestions > 0) {
            return response()->json([
                'error' => 'Unlabeled questions',
                'message' => "พบคำถามที่ยังไม่มีชื่อ จำนวน {$unlabeledQuestions} ข้อ กรุณากรอกชื่อคำถาม"
            ], 422);
        }

        // ใช้ User ID ที่มาจาก request (ผู้ล็อกอิน) ถ้าไม่มีให้ใช้ 1 เป็นค่าเริ่มต้น
        $userId = $this->currentUserId ?: 1;
        $currentUser = Auth::user();
        $currentUserRole = optional($currentUser)->role->Role_name ?? null;
        if ($currentUserRole === 'Super Admin') {
            $ownerInput = $payload['owner_id'] ?? ($request->input('owner_id') ?? null);
            if ($ownerInput !== null && is_numeric($ownerInput)) {
                $candidate = (int)$ownerInput;
                if (User::where('User_id', $candidate)->exists()) {
                    $userId = $candidate;
                }
            }
        }

        // อ่านค่า course (ถ้ามี) — จะถูกเก็บลงคอลัมน์ `course` ของตาราง Form
        $course = $payload['course'] ?? ($request->input('course') ?? null);

        // อ่านสถานะจาก frontend (active/draft)
        $statusStr = strtolower($payload['status'] ?? ($request->input('status') ?? 'draft'));
        // ค่าเริ่มต้น: draft -> 3
        $statusNum = ($statusStr === 'active') ? 1 : 3; // 1 = active, 3 = draft

        // เพิ่ม [ร่าง] นำหน้าชื่อแบบประเมินถ้าเป็นแบบร่าง
        if ($statusNum === 3 && strpos($title, '[ร่าง]') !== 0) {
            $title = '[ร่าง] ' . $title;
        }

        // ปรับรูปแบบวันที่ที่เข้ามาให้เป็นค่าที่จะเก็บในฐานข้อมูล
        // คืออะไร: ถ้าลูกค้าส่ง startDate/endDate มา จะพยายามแปลงเป็นเวลา Asia/Bangkok
        // ทำไม: เพื่อให้เวลาใน DB สอดคล้องกับเขตเวลาประเทศไทย และสะท้อนชั่วโมงที่ผู้ใช้เลือก
        $startDate = null;
        if (isset($payload['startDate']) && trim((string)($payload['startDate'] ?? '')) !== '') {
            try {
                // ข้อมูลวันที่ที่ลูกค้าส่งอาจมี timezone offset (เช่น +07:00)
                // แปลงเป็นเขตเวลา Asia/Bangkok เพื่อให้ชั่วโมงที่บันทึกตรงกับที่ผู้ใช้เห็น
                $dt = Carbon::parse($payload['startDate'])->timezone('Asia/Bangkok');
                $startDate = $dt->format('Y-m-d H:i:s');
            } catch (\Exception $e) {
                $startDate = $this->nowLocal->format('Y-m-d H:i:s');
            }
        } else {
            // ถ้าไม่ได้ส่ง startDate มา ให้ใช้เวลาปัจจุบันของประเทศไทยเป็นค่าเริ่มต้น
            $startDate = $this->nowLocal->format('Y-m-d H:i:s');
        }

        $endDate = null;
        if (array_key_exists('endDate', $payload)) {
            $endDateRaw = $payload['endDate'];
            if ($endDateRaw === null || trim((string)$endDateRaw) === '') {
                $endDate = null;
            } else {
                try {
                    $dt = Carbon::parse($endDateRaw)->timezone('Asia/Bangkok');
                    $endDate = $dt->format('Y-m-d H:i:s');
                } catch (\Exception $e) {
                    $endDate = null;
                }
            }
        } else {
            $endDate = null;
        }

        // If the user requested "active" but the start date is in the future,
        // store the form as pending (2) so the automatic opener can activate it
        // when the start time arrives. This prevents a form being immediately
        // marked active even though its start is scheduled later.
        if ($statusStr === 'active') {
            try {
                $startCheck = Carbon::parse($startDate, 'Asia/Bangkok')->timezone('Asia/Bangkok');
                if ($startCheck->gt($this->nowLocal)) {
                    $statusNum = 2; // pending/scheduled
                } else {
                    $statusNum = 1; // active now
                }
            } catch (\Exception $e) {
                // fallback to requested status (active)
                $statusNum = 1;
            }
        }

        try {
            DB::beginTransaction();

            $form = Form::create([
                'Form_name' => $title,
                'Form_status' => $statusNum,
                'Form_limit' => intval($payload['limit'] ?? 0),
                'Form_start_date' => $startDate,
                'Form_end_date' => $endDate,
                'Form_create_at' => now(),
                'User_id' => $userId,
                'Form_json' => $formJson,
                'course' => $course,
            ]);

            $roleInput = $payload['role'] ?? ($request->input('role') ?? null);
            try {
                if ($roleInput !== null && strtolower((string)$roleInput) !== 'all') {
                    $roleIds = [];
                    if (is_array($roleInput)) {
                        foreach ($roleInput as $r) {
                            if (is_numeric($r)) {
                                $role = Role::find(intval($r));
                            } else {
                                $role = Role::where('Role_name', $r)->first();
                            }
                            if ($role) $roleIds[] = $role->Role_id;
                        }
                    } else {
                        if (is_numeric($roleInput)) {
                            $role = Role::find(intval($roleInput));
                        } else {
                            $role = Role::where('Role_name', $roleInput)->first();
                        }
                        if ($role) $roleIds[] = $role->Role_id;
                    }
                    if (!empty($roleIds)) {
                        $form->roles()->sync(array_values(array_unique($roleIds)));
                    }
                } else {
                    $form->roles()->detach();
                }
            } catch (\Exception $e) {
                Log::warning('Failed to sync form roles: ' . $e->getMessage());
            }

            DB::commit();

            $url = route('Form.take', $form->Form_uuid);
            return response()->json(['id' => $form->Form_id, 'uuid' => $form->Form_uuid, 'url' => $url], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to create form: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to create form', 'exception' => $e->getMessage()], 500);
        }
    }

    /**
     * แสดงแบบประเมินให้ผู้ตอบ (หน้ากรอกข้อมูล)
     * คืออะไร: โหลด JSON โครงสร้างจาก `Form_json` ถ้ามี แล้วส่งไปยัง view สำหรับการกรอก
     * ทำไม: เพื่อแยกหน้าดีไซน์กับหน้ากรอกออกจากกัน และให้หน้า take ใช้งานข้อมูลที่เก็บไว้
     */
    public function take(Request $request, $uuid)
    {
        // เตรียมค่าร่วมสำหรับคำขอแบบ take (โหลด form ตาม uuid ไว้ล่วงหน้า)
        $this->initRequestContext(request(), $uuid);
        $form = $this->currentForm ?: Form::where('Form_uuid', $uuid)->firstOrFail();

        // ตรวจสอบให้แน่ใจว่าสถานะฟอร์มเป็นปัจจุบัน (อาจเปลี่ยนได้เมื่อถึงวันสิ้นสุดหรือครบขีดจำกัด)
        // คืออะไร: รีเฟรชสถานะจาก DB โดยเรียกเมธอดช่วย เพื่อป้องกันการอนุญาตเข้าถึงฟอร์มที่ปิดไปแล้ว
        // ทำไม: ป้องกันการให้ผู้ใช้กรอกฟอร์มที่ควรถูกปิดไปแล้ว
        try {
            $meta = $this->ensureFormStatusUpToDate($form);
        } catch (\Exception $e) {
            Log::warning('Failed to refresh form status: ' . $e->getMessage());
            $meta = null;
        }

        // หากฟอร์มถูกปิดในฐานข้อมูล ให้เปลี่ยนเส้นทางไปหน้า accept/disabled
        // คืออะไร: เช็กสถานะใน DB แล้ว redirect ไปยังหน้าแสดงผลที่เหมาะสม
        // ทำไม: เพื่อแยกการแสดงผลสำหรับผู้ที่ส่งแล้วกับผู้ที่เข้ามาโดยทั่วไป
        if (((int)($form->Form_status ?? 0) !== 1)) {
            $notStarted = false;
            try {
                if (!empty($form->Form_start_date)) {
                    $rawStart = $form->getAttributes()['Form_start_date'] ?? $form->Form_start_date;
                    $start = Carbon::parse($rawStart, 'Asia/Bangkok')->timezone('Asia/Bangkok');
                    $notStarted = $start->gt($this->nowLocal); // ถ้าเวลาปัจจุบันยังน้อยกว่าวันเริ่ม → ยังไม่เริ่ม
                }
            } catch (\Exception $e) {
                $notStarted = false;
            }
            if ($notStarted) {
                $displayStart = null;
                try {
                    $rawStart = $form->getAttributes()['Form_start_date'] ?? $form->Form_start_date;
                    $start = Carbon::parse($rawStart, 'Asia/Bangkok')->timezone('Asia/Bangkok');
                    $displayStart = $start->toIso8601String(); // ส่ง ISO เพื่อให้ฝั่ง client format เองได้ง่าย
                } catch (\Exception $e) {}
                return view('Form.AlertPage.Alert', [
                    'variant' => 'not_started',
                    'start' => $displayStart,
                    'refresh_url' => $request->fullUrl(), // คง query string เดิมเพื่อไม่ทิ้งบริบท (เช่น training)
                    'form' => $form
                ]);
            }
            return redirect()->route('accept', ['uuid' => $uuid]);
        }

        // ถ้าผู้ใช้คนนี้ได้ส่งฟอร์มนี้แล้ว ให้เปลี่ยนเส้นทางไปยังหน้า accept
        try {
            // การจำกัดโดยบทบาท (roles): หากฟอร์มมีการกำหนดบทบาท จะอนุญาตเฉพาะผู้ใช้ที่มีบทบาทตรงกัน
            // คืออะไร: ตรวจดู pivot relation `roles` ของฟอร์มเพื่อดูว่าจำกัดหรือไม่
            // ทำไม: บางแบบฟอร์มต้องการจำกัดการเข้าถึงเฉพาะกลุ่มผู้ใช้บางประเภท
            try {
                // ใช้ relation ที่โหลดมาแล้วจาก Model (ปลอดภัยกว่า) และแปลงค่าเป็นจำนวนเต็ม
                $assignedRoles = $form->roles->pluck('Role_id')->map(fn($v) => intval($v))->toArray();
            } catch (\Exception $e) {
                $assignedRoles = [];
            }
            if (!empty($assignedRoles)) {
                if (!Auth::check()) {
                    Log::info('Survey access blocked: unauthenticated user for form with role restrictions', ['form' => $form->Form_id, 'assigned' => $assignedRoles]);
                    return redirect()->route('rolealert', ['uuid' => $uuid]);
                }
                $userRoleId = intval(Auth::user()->Role_id ?? 0);
                if ($userRoleId === 0 || !in_array($userRoleId, $assignedRoles, true)) {
                    Log::info('Survey access blocked: user role not permitted', ['form' => $form->Form_id, 'assigned' => $assignedRoles, 'user_role' => $userRoleId]);
                    return redirect()->route('rolealert', ['uuid' => $uuid]);
                }
            }

            if (Auth::check()) {
                $userId = Auth::user()->User_id;
                $already = ResponseModel::where('Form_id', $form->Form_id)->where('User_id', $userId)->exists();
                if ($already) {
                    return redirect()->route('accept', ['uuid' => $uuid]);
                }
            } else {
                // สำหรับผู้เยี่ยมชม (guest) อนุญาตให้กรอกซ้ำได้ ดังนั้นไม่ควรรีไดเร็กต์เฉพาะจาก session
            }
        } catch (\Exception $e) {
            // ถ้าการตรวจสอบล้มเหลว ให้อนุญาตให้ผู้ใช้ดำเนินการปกติต่อไป (ไม่บล็อกการเข้าถึง)
            Log::warning('Failed to check existing responses for redirection: ' . $e->getMessage());
        }

        // การตรวจสอบว่ามากจากระบบอบรมอีกครั้ง
        if (!empty($form->course)) {
            $status = app(TrainingAccessController::class)->verify($request, $form, $uuid);
            if (!$status['ok']) {

                if (($status['view'] ?? null) === 'evaluated') {
                    return view('Form.AlertPage.Alert', ['variant' => 'accept']);
                }

                return view('Form.AlertPage.Assess', [
                    'type' => $status['type'],
                    'title' => 'Access denied',
                    'message' => $status['message'],
                    'action' => [
                        'text' => 'กลับหน้าแรก',
                        'url' => url('/')
                    ]
                ]);
            }
        } else {
            // ฟอร์มอิสระ → ล้าง context ทิ้งกันพลาด
            session()->forget('enrollment_for_form_' . $form->Form_id);
        }


        // ถ้าฟิลด์ Form_json มีค่าเป็นอาร์เรย์ ให้ใช้โครงสร้างนั้นเป็นแบบฟอร์ม
        // ถ้าไม่มี ให้สร้างโครงสร้างพื้นฐานแบบง่ายเพื่อให้หน้า take ทำงานได้
        $json = $form->Form_json;
        if (!is_array($json) || empty($json)) {
            $json = [
                'title' => $form->Form_name ?? 'Untitled Survey',
                'description' => '',
                'pages' => [
                    [
                        'name' => 'หน้าที่ 1',
                        'elements' => []
                    ]
                ]
            ];
        }

        return view('Form.Form', ['survey' => $json, 'formModel' => $form]);
    }

    /**
     * รับส่งแบบประเมินที่กรอกเสร็จ (บันทึก Response และ Answer)
     * คืออะไร: ยอมรับ JSON หรือฟอร์มที่มีคำตอบหลายค่า แล้วบันทึกลงตาราง Response/Answer
     * ทำไม: แยกการบันทึกผลคำตอบให้อยู่ในธุรกรรม และให้ frontend ได้ URL เพื่อนำผู้ใช้ไปหน้ารับรอง
     */
    public function submit(Request $request, $uuid)
    {
        // เตรียมค่าร่วมก่อนบันทึกคำตอบ (submit)
        $this->initRequestContext($request, $uuid);
        $form = $this->currentForm ?: Form::where('Form_uuid', $uuid)->first();
        $payload = $request->json()->all() ?: $request->all();
        $answers = $payload['answers'] ?? $payload['responses'] ?? [];
        // กันคลิกซ้ำซ้อนระดับโค้ด (ไม่แก้ DB): สร้างล็อกชั่วคราวต่อ session+form ภายในเวลาสั้นๆ
        // เหมาะสำหรับกรณี guest ด้วย
        try {
            $sessionId = $request->session()->getId() ?: 'nosess';
            $lockKey = 'form_submit_lock:' . ($form ? $form->Form_id : 'null') . ':' . $sessionId; // คีย์ล็อกป้องกันกดซ้ำ
            $resultKey = 'form_submit_result:' . ($form ? $form->Form_id : 'null') . ':' . $sessionId; // เก็บผลลัพธ์ response_id ชั่วคราว
            $acquired = Cache::add($lockKey, time(), 10); // ได้ล็อกไหม (TTL 10s)
            if (!$acquired) {
                $acceptUrl = route('accept', ['uuid' => $uuid]);
                try { session(['last_submitted_form' => optional($form)->Form_id]); } catch (\Throwable $e) {}
                $existingId = Cache::get($resultKey); // ถ้ามีผลลัพธ์เก่าแล้ว คืน id เดิมให้เลย
                if ($existingId) {
                    return response()->json([
                        'success' => true,
                        'response_id' => $existingId,
                        'accept_url' => $acceptUrl
                    ], 201);
                }
                for ($i = 0; $i < 10; $i++) {
                    usleep(100000); // รอ 100ms แล้วลองอ่าน resultKey ซ้ำ (รวม ~1s)
                    $existingId = Cache::get($resultKey);
                    if ($existingId) {
                        return response()->json([
                            'success' => true,
                            'response_id' => $existingId,
                            'accept_url' => $acceptUrl
                        ], 201);
                    }
                }
                return response()->json([
                    'success' => true,
                    'accept_url' => $acceptUrl
                ], 201);
            }
        } catch (\Throwable $e) {
            // ถ้าล็อกล้มเหลว จะไปต่อโดยไม่บล็อก
        }
        // เก็บ enroll id
        $enrollmentId = session('enrollment_for_form_' . $form->Form_id);
        if (!empty($form->course) && !$enrollmentId) {
            abort(403, 'Enrollment is required for this form');
        }
        // ทำไปแล้ว
        if (!empty($form->course)) {
            $status = app(TrainingAccessController::class)->checkEnrollmentStatus($enrollmentId);
            // dd($status);
            if (!empty($status['evaluated'])) {
                // ทำไปแล้ว
                $acceptUrl = route('accept', ['uuid' => $uuid]);
                return response()->json([
                    'success' => false,
                    'message' => 'ทำแล้วนะครับ',
                    'accept_url' => $acceptUrl
                ], 419);
            }
        }

        // กำหนดผู้ตอบ: ถ้าผู้ใช้ล็อกอิน ใช้ id ของผู้ใช้ หากเป็น guest สร้างตัวระบุชั่วคราว
        // คืออะไร: ไม่สร้างหรือใช้บัญชี guest ที่ถาวร แต่เก็บสตริงชั่วคราวเพื่อผูกคำตอบกับ session/guest
        // ทำไม: ป้องกันการสร้างบัญชีผู้ใช้เทียม และยังสามารถเช็กคำตอบของ guest ได้ในระยะสั้น
        if (Auth::check()) {
            $userId = Auth::user()->User_id;
            $guestIdentifier = null;
        } else {
            $userId = null;
            $guestIdentifier = 'guest' . Str::random(8); // e.g. guestAb3X9kQ1
        }

        // ตรวจสอบว่าฟอร์มยังเปิดรับคำตอบก่อนจะบันทึก
        // คืออะไร: โหลดฟอร์มจาก DB แล้วรีเฟรชสถานะอีกครั้งก่อนอนุญาตให้บันทึกคำตอบ
        // ทำไม: ป้องกันการบันทึกคำตอบเมื่อฟอร์มถูกปิดระหว่างที่ผู้ใช้กรอก
        try {
            if ($form) {
                try {
                    $this->ensureFormStatusUpToDate($form);
                } catch (\Exception $e) {
                    Log::warning('Failed to refresh form status in submit(): ' . $e->getMessage());
                }
                if (((int)($form->Form_status ?? 0) !== 1)) {
                    $acceptUrl = route('accept', ['uuid' => $uuid]);
                    return response()->json([
                        'success' => false,
                        'message' => 'แบบประเมินนี้ปิดไม่รับคำตอบแล้ว',
                        'accept_url' => $acceptUrl
                    ], 409);
                }
            }
        } catch (\Exception $e) {
            // ดำเนินการต่อ (fail-safe: อนุญาตให้ submit ถ้าการเช็กสถานะล้มเหลว)
            Log::warning('Status check before submit failed: ' . $e->getMessage());
        }

        try {
            DB::beginTransaction();

            $response = ResponseModel::create([
                'User_id' => $userId,
                'Form_id' => $form->Form_id,
                'Time' => now(),
                'guest_identifier' => $guestIdentifier ?? null,
                'ip_address' => $request->ip(),
                'enroll' => $enrollmentId
            ]);

            // แจ้งระบบอบรมเมื่อมีการส่งคำตอบสำเร็จ
            if ($enrollmentId) {
                /** @var \Illuminate\Http\Client\Response $res */
                // update status Evaluated
                $res = Http::withHeaders([
                    // ลงนามคำขอด้วย HMAC เพื่อให้ระบบปลายทางตรวจสอบความถูกต้อง
                    'X-SERVICE-SIGNATURE' => hash_hmac(
                        'sha256',
                        $enrollmentId,
                        env('CROSS_SYSTEM_SECRET')
                    )
                ])->post(
                    config('services.tms.url') . '/api/update-status-evaluate',
                    ['enrollmentId' => $enrollmentId]
                );
                // เช็คสถานะ
                if ($res->json('error')) {
                    $acceptUrl = route('accept', ['uuid' => $uuid]);
                    return response()->json([
                        'response_id' => $response->Response_id,
                        'accept_url' => $acceptUrl
                    ], 201);
                }

                if (!$res->ok()) {
                    throw new \Exception('Training system update failed: ' . $res);
                }
            }

            $collected = []; // เก็บคำตอบทุกข้อรวมเป็นแผนที่ key->value (หรือ array)
            foreach ($answers as $ans) {
                // ตัวระบุคำถามจากฝั่งไคลเอนต์ (อาจเป็นสตริงเช่น 'q_u0zkcq1ie')
                $qidRaw = $ans['question_id'] ?? $ans['questionId'] ?? $ans['Question_id'] ?? null;

                // ไม่ใช้ Question_id แล้ว: เก็บคีย์คำถามต้นฉบับทั้งหมดแทน
                $questionId = null; // legacy placeholder (no longer written to DB)

                if (isset($ans['answer'])) {
                    $answerValue = $ans['answer'];
                } elseif (isset($ans['value'])) {
                    $answerValue = $ans['value'];
                } elseif (isset($ans['Answer_text'])) {
                    $answerValue = $ans['Answer_text'];
                } else {
                    $answerValue = $ans;
                }

                // ปรับค่าคำตอบให้อยู่ในรูปแบบที่เหมาะสม: ถ้าเป็น array/object ให้เก็บเป็น JSON
                // มิฉะนั้นเก็บเป็นสตริงปกติ
                if (is_array($answerValue) || is_object($answerValue)) {
                    $answerText = json_encode($answerValue, JSON_UNESCAPED_UNICODE);
                } else {
                    $answerText = (string) $answerValue;
                }

                // เก็บคำตอบลงในแอเรย์รวม (keyed by client question key)
                $key = $qidRaw ?? ('idx_' . count($collected)); // หากไม่มีคีย์จาก client ให้สร้าง index-based
                // หากคีย์มีหลายค่าที่ส่งซ้ำ ให้รวมเป็นอาร์เรย์
                if (array_key_exists($key, $collected)) {
                    if (!is_array($collected[$key])) {
                        $collected[$key] = [$collected[$key]];
                    }
                    $collected[$key][] = (is_array($answerValue) || is_object($answerValue)) ? $answerValue : $answerText;
                } else {
                    $collected[$key] = (is_array($answerValue) || is_object($answerValue)) ? $answerValue : $answerText;
                }
            }

            // สร้าง Answer เดียวที่เก็บคำตอบทั้งหมดในฟิลด์ Answer_text (JSON)
            try {
                $answerTextToStore = json_encode($collected, JSON_UNESCAPED_UNICODE);
            } catch (\Exception $e) {
                $answerTextToStore = json_encode([], JSON_UNESCAPED_UNICODE);
            }

            Answer::create([
                'Response_id' => $response->Response_id,
                'Answer_text' => $answerTextToStore,
            ]);

            DB::commit();

            // หลังจากบันทึกคำตอบ ให้ประเมินสถานะฟอร์มอีกครั้ง (อาจปิดเมื่อถึงขีดจำกัด)
            try {
                if ($form) {
                    $this->ensureFormStatusUpToDate($form);
                }
            } catch (\Exception $e) {
                Log::warning('Failed to refresh form status after submit: ' . $e->getMessage());
            }

            // เก็บ id แบบฟอร์มล่าสุดที่ส่งลงใน session เพื่อให้หน้า accept ตรวจสอบได้ (สำหรับ guest)
            session(['last_submitted_form' => $form->Form_id]);

            // ส่งผลลัพธ์กลับเป็น JSON เสมอ พร้อม URL สำหรับ redirect
            // คืออะไร: ให้ทั้ง AJAX และ non-AJAX สามารถไปยังหน้า accept ได้โดยรับค่า JSON
            // ทำไม: บ้างไคลเอนต์ต้องการ JSON response มากกว่า HTML redirect
            $acceptUrl = route('accept', ['uuid' => $uuid]);
            try {
                $sessionId = $request->session()->getId() ?: 'nosess';
                $resultKey = 'form_submit_result:' . ($form ? $form->Form_id : 'null') . ':' . $sessionId;
                Cache::put($resultKey, $response->Response_id, 60); // เก็บ response_id 60s ให้คำขอซ้ำอ่านได้
            } catch (\Throwable $e) {}
            try {
                $sessionId = $request->session()->getId() ?: 'nosess';
                $lockKey = 'form_submit_lock:' . ($form ? $form->Form_id : 'null') . ':' . $sessionId;
                Cache::forget($lockKey); // ปลดล็อกเมื่อเสร็จสิ้น
            } catch (\Throwable $e) {}
            return response()->json([
                'success' => true,
                'response_id' => $response->Response_id,
                'accept_url' => $acceptUrl
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to save response: ' . $e->getMessage());
            try {
                $sessionId = $request->session()->getId() ?: 'nosess';
                $lockKey = 'form_submit_lock:' . ($form ? $form->Form_id : 'null') . ':' . $sessionId;
                Cache::forget($lockKey); // เผื่อกรณีผิดพลาด ให้ปลดล็อกด้วย
            } catch (\Throwable $te) {}
            return response()->json(['error' => 'Failed to save response', 'exception' => $e->getMessage()], 500);
        }
    }

    /**
     * แสดงหน้าการแจ้งเตือนสิทธิ์ เมื่อผู้ใช้ไม่มีสิทธิ์เข้าถึงฟอร์ม
     * คืออะไร: หน้าจอที่บอกเหตุผลว่าทำไมไม่สามารถเข้าถึงฟอร์มได้ (เช่น บทบาทไม่ตรง)
     */
    public function rolealert($uuid = null)
    {
        // เตรียมค่าร่วมสำหรับหน้าแจ้งเตือนสิทธิ์ (role alert)
        $this->initRequestContext(request(), $uuid);
        $form = $this->currentForm;

        return view('Form.AlertPage.Alert', ['variant' => 'role', 'form' => $form]);
    }

    /**
     * คืนค่าสถานะปัจจุบันของแบบประเมิน (JSON) สำหรับการ polling แบบเรียลไทม์
     * คืออะไร: ส่งข้อมูล status_num/status พร้อมเหตุผลปิดและเวลาเริ่ม/สิ้นสุด
     * ทำไม: ฝั่ง UI สามารถอัปเดตสถานะการเปิด/ปิดโดยไม่ต้องรีเฟรชทั้งหน้า
     */
    public function status(Request $request, $uuid)
    {
        $this->initRequestContext($request, $uuid);
        $form = $this->currentForm ?: Form::where('Form_uuid', $uuid)->firstOrFail();
        try {
            $meta = $this->ensureFormStatusUpToDate($form);
        } catch (\Exception $e) {
            $meta = [
                'participantsCount' => null,
                'limit' => intval($form->Form_limit ?? 0),
                'closedByLimit' => false,
                'closedByTime' => false,
            ];
        }
        $statusNum = intval($form->Form_status ?? 0);
        $statusStr = 'inactive';
        if ($statusNum === 1) $statusStr = 'active';
        elseif ($statusNum === 2) $statusStr = 'pending';
        elseif ($statusNum === 3) $statusStr = 'draft';
        $nowLocal = Carbon::now('Asia/Bangkok');
        $startIso = null;
        $endIso = null;
        if (!empty($form->Form_start_date)) {
            try {
                $raw = $form->getAttributes()['Form_start_date'] ?? $form->Form_start_date;
                $startIso = Carbon::parse($raw, 'Asia/Bangkok')->timezone('Asia/Bangkok')->toIso8601String();
            } catch (\Exception $e) {
                $startIso = null;
            }
        }
        if (!empty($form->Form_end_date)) {
            try {
                $raw = $form->getAttributes()['Form_end_date'] ?? $form->Form_end_date;
                $endIso = Carbon::parse($raw, 'Asia/Bangkok')->timezone('Asia/Bangkok')->toIso8601String();
            } catch (\Exception $e) {
                $endIso = null;
            }
        }
        $reason = null; // สาเหตุที่ไม่ active: time_closed / limit_closed / not_started / manual
        if ($statusNum !== 1) {
            if (!empty($meta['closedByTime'])) {
                $reason = 'time_closed';
            } elseif (!empty($meta['closedByLimit'])) {
                $reason = 'limit_closed';
            } else {
                $notStarted = false;
                if ($startIso) {
                    try {
                        $startDt = Carbon::parse($startIso, 'Asia/Bangkok')->timezone('Asia/Bangkok');
                        $notStarted = $startDt->gt($nowLocal);
                    } catch (\Exception $e) {
                        $notStarted = false;
                    }
                }
                $reason = $notStarted ? 'not_started' : 'manual';
            }
        }
        return response()->json([
            'status' => $statusStr,
            'status_num' => $statusNum,
            'reason' => $reason,
            'start' => $startIso,
            'end' => $endIso,
            'now' => $nowLocal->toIso8601String(),
            'limit' => intval($form->Form_limit ?? 0),
            'participants' => $meta['participantsCount'] ?? null,
        ]);
    }

    /**
     * ส่งคืนรายชื่อผู้ตอบแบบประเมินเป็น JSON (ตาม uuid ของฟอร์ม)
     * คืออะไร: ดึงชื่อผู้ตอบจากตาราง Response (ถ้ามี user ให้ใช้ชื่อผู้ใช้, ไม่งั้นขึ้นต้นด้วย Guest)
     * ทำไม: ใช้เป็นข้อมูลสำหรับฟีเจอร์สุ่มรายชื่อหรือแสดงสรุปผู้เข้าร่วม
     */
    public function respondentsJson(Request $request, $uuid)
    {
        $this->initRequestContext($request, $uuid);
        $form = $this->currentForm ?: Form::where('Form_uuid', $uuid)->first();
        if (!$form) return response()->json(['error' => 'not_found'], 404);

        try {
            $responses = ResponseModel::with('user')->where('Form_id', $form->Form_id)->orderBy('Time', 'desc')->get();
            $names = [];
            foreach ($responses as $r) {
                $name = null;
                if (!empty($r->user) && !empty($r->user->User_name)) {
                    $name = trim($r->user->User_name);
                } elseif (!empty($r->guest_identifier)) {
                    $name = 'Guest - ' . trim($r->guest_identifier);
                } else {
                    $name = 'Guest';
                }
                if ($name !== null && $name !== '' && $name !== '-') $names[] = $name;
            }
            // unique and return
            $unique = array_values(array_unique($names));
            return response()->json($unique);
        } catch (\Exception $e) {
            return response()->json(['error' => 'server_error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * สรุปจำนวนแบบประเมินแยกตามสถานะ (active/pending/draft/inactive) เป็น JSON
     * คืออะไร: ใช้เก็บตัวเลขสรุปบนหน้า List เพื่อแสดงแถบสถิติด้านบน
     * ทำไม: ลดภาระการประมวลผลฝั่ง Blade และใช้ซ้ำได้กับการกรอง/ค้นหา
     */
    public function statusCounts(Request $request)
    {
        $this->initRequestContext($request);
        try {
            $query = Form::query()->with('user');
            // Apply role-based restriction: Admin and Super Admin (Role_id == 2 or 1)
            // have been configured to only see their own forms in this deployment
            $currentUser = Auth::user();
            $currentUserRoleId = intval(optional($currentUser)->Role_id ?? 0);
            if ($currentUser && ($currentUserRoleId === 2 || $currentUserRoleId === 1)) {
                $query->where('User_id', $currentUser->User_id);
            }
            $filter = $request->query('filter');
            if ($filter === 'mine' && Auth::check()) {
                $query->where('User_id', Auth::user()->User_id);
            }
            $search = trim((string) $request->query('q', ''));
            if ($search !== '') {
                $term = '%' . str_replace('%', '\\%', $search) . '%';
                $query->where(function ($q) use ($term) {
                    $q->where('Form_name', 'like', $term)
                      ->orWhereHas('user', function ($uq) use ($term) {
                          $uq->where('User_name', 'like', $term);
                      });
                });
            }
            // กรองตามวันที่สร้าง (รองรับ created_from และ created_to)
            $createdFrom = $request->query('created_from');
            if (!empty($createdFrom)) {
                try {
                    $dt = Carbon::parse($createdFrom, 'Asia/Bangkok')->startOfDay()->timezone('Asia/Bangkok');
                    $query->where('Form_create_at', '>=', $dt->format('Y-m-d H:i:s'));
                } catch (\Exception $e) {
                    // ignore
                }
            }
            $createdTo = $request->query('created_to');
            if (!empty($createdTo)) {
                try {
                    $dt = Carbon::parse($createdTo, 'Asia/Bangkok')->endOfDay()->timezone('Asia/Bangkok');
                    $query->where('Form_create_at', '<=', $dt->format('Y-m-d H:i:s'));
                } catch (\Exception $e) {
                    // ignore
                }
            }
            $statusFilter = $request->query('status');
            if ($statusFilter) {
                $sf = strtolower($statusFilter);
                if ($sf === 'active') {
                    $query->where('Form_status', 1);
                } elseif ($sf === 'pending') {
                    $query->where('Form_status', 2);
                } elseif ($sf === 'draft') {
                    $query->where('Form_status', 3);
                } elseif ($sf === 'inactive') {
                    $query->whereNotIn('Form_status', [1, 2, 3]);
                }
            }
            $stats = $query->select([])->selectRaw('
                count(*) as total,
                sum(case when Form_status = 1 then 1 else 0 end) as active,
                sum(case when Form_status = 2 then 1 else 0 end) as pending,
                sum(case when Form_status = 3 then 1 else 0 end) as draft,
                sum(case when Form_status != 1 and Form_status != 2 and Form_status != 3 then 1 else 0 end) as inactive
            ')->first();
            return response()->json([
                'total' => intval($stats->total ?? 0),
                'active' => intval($stats->active ?? 0),
                'pending' => intval($stats->pending ?? 0),
                'draft' => intval($stats->draft ?? 0),
                'inactive' => intval($stats->inactive ?? 0),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => true, 'message' => $e->getMessage()], 500);
        }
    }
    /**
     * แสดงหน้าแก้ไขแบบประเมิน (reuse builder view)
     */
    public function edit(Request $request, $uuid)
    {
        $this->initRequestContext($request, $uuid);
        $form = $this->currentForm ?: Form::where('Form_uuid', $uuid)->firstOrFail();

        // permission check similar to Subdashboard: Super Admin can edit all; Admin can edit own (not Super Admin's)
        $currentUser = Auth::user();
        $currentUserRole = optional($currentUser)->role->Role_name ?? null;
        $formOwnerRole = optional(optional($form)->user)->role->Role_name ?? null;

        $canEdit = false;
        if ($currentUserRole === 'Super Admin') {
            $canEdit = true;
        } elseif ($currentUserRole === 'Admin') {
            if ($form && $form->User_id === ($currentUser->User_id ?? null) && $formOwnerRole !== 'Super Admin') {
                $canEdit = true;
            }
        }

        // Lock editing if there are existing responses
        try {
            $respondents = ResponseModel::where('Form_id', $form->Form_id)->count();
        } catch (\Exception $e) {
            $respondents = 0;
        }
        if ($respondents > 0) $canEdit = false;

        if (!$canEdit) {
            return redirect()->back()->with('error', 'คุณไม่มีสิทธิ์แก้ไขแบบประเมินนี้');
        }

        // prepare payload for builder view
        $json = $form->Form_json;
        if (!is_array($json) || empty($json)) {
            $json = [
                'title' => $form->Form_name ?? 'Untitled Survey',
                'description' => '',
                'pages' => [
                    ['name' => 'หน้าที่ 1', 'elements' => []]
                ]
            ];
        }

        return view('Form/Create-survey', ['formModel' => $form, 'survey' => $json]);
    }

    /**
     * บันทึกการแก้ไขแบบประเมิน
     */
    public function update(Request $request, $uuid)
    {
        $this->initRequestContext($request, $uuid);
        $form = $this->currentForm ?: Form::where('Form_uuid', $uuid)->firstOrFail();

        // basic permission check (reuse same logic as edit)
        $currentUser = Auth::user();
        $currentUserRole = optional($currentUser)->role->Role_name ?? null;
        $formOwnerRole = optional(optional($form)->user)->role->Role_name ?? null;
        $canEdit = false;
        if ($currentUserRole === 'Super Admin') {
            $canEdit = true;
        } elseif ($currentUserRole === 'Admin') {
            if ($form && $form->User_id === ($currentUser->User_id ?? null) && $formOwnerRole !== 'Super Admin') {
                $canEdit = true;
            }
        }
        try {
            $respondents = ResponseModel::where('Form_id', $form->Form_id)->count();
        } catch (\Exception $e) {
            $respondents = 0;
        }
        if ($respondents > 0) $canEdit = false;
        if (!$canEdit) {
            return response()->json(['error' => 'forbidden', 'message' => 'คุณไม่มีสิทธิ์แก้ไขแบบประเมินนี้'], 403);
        }

        $payload = $request->json()->all() ?: $request->all();
        $title = $payload['title'] ?? ($request->input('title') ?? $form->Form_name);
        $description = $payload['description'] ?? ($request->input('description') ?? ($form->Form_json['description'] ?? ''));
        $pages = $payload['pages'] ?? ($request->input('pages') ?? ($form->Form_json['pages'] ?? null));
        $elements = $payload['elements'] ?? ($request->input('elements') ?? ($form->Form_json['elements'] ?? null));
        $theme = $payload['theme'] ?? ($request->input('theme') ?? ($form->Form_json['theme'] ?? null));

        // validation: title + at least one question
        if (trim((string)$title) === '') {
            return response()->json(['error' => 'Title is required'], 422);
        }

        $formJson = [
            'title' => $title,
            'description' => $description,
            'pages' => $pages,
            'elements' => $elements,
            'theme' => is_array($theme) ? [
                'primary' => strtoupper((string)($theme['primary'] ?? '#FFBB00')),
                'secondary' => strtoupper((string)($theme['secondary'] ?? '#FFFFFF')),
                'third' => strtoupper((string)($theme['third'] ?? '#1F60E3')),
                'bgSoft' => strtoupper((string)($theme['bgSoft'] ?? '#EEEEEE')),
                'headImageUrl' => isset($theme['headImageUrl']) ? (string)$theme['headImageUrl'] : null,
            ] : null,
        ];

        // quick question count walk (reuse simplified walker)
        $totalQuestions = 0;
        $walkElements = function ($els) use (&$walkElements, &$totalQuestions) {
            if (!is_array($els)) return;
            foreach ($els as $el) {
                $e = is_array($el) ? $el : (array)$el;
                $type = $e['type'] ?? $e['Type'] ?? null;
                $isHeading = $e['isHeading'] ?? $e['is_heading'] ?? false;
                $displayOnly = $e['displayOnly'] ?? $e['display_only'] ?? false;
                if ($type === 'paneldynamic') {
                    $tpl = $e['templateElements'] ?? $e['template_elements'] ?? [];
                    $walkElements($tpl);
                    continue;
                }
                if ($isHeading || $displayOnly) continue;
                $totalQuestions++;
            }
        };
        if (!empty($formJson['pages']) && is_array($formJson['pages'])) {
            foreach ($formJson['pages'] as $p) {
                $els = $p['elements'] ?? $p['Elements'] ?? [];
                $walkElements($els);
            }
        } else {
            $walkElements($formJson['elements'] ?? []);
        }
        if ($totalQuestions < 1) {
            return response()->json(['error' => 'No questions', 'message' => 'ต้องมีคำถามอย่างน้อย 1 ข้อ'], 422);
        }

        // status handling
        // If client provided an explicit `status`, respect it; otherwise preserve current status
        $statusNum = intval($form->Form_status ?? 3);
        if (array_key_exists('status', $payload) || $request->has('status')) {
            $statusStr = strtolower($payload['status'] ?? $request->input('status'));
            if ($statusStr === 'active') {
                $statusNum = 1;
            } elseif ($statusStr === 'pending' || $statusStr === 'scheduled') {
                $statusNum = 2;
            } elseif ($statusStr === 'draft') {
                $statusNum = 3;
            }
        }
        if ($statusNum === 3 && strpos($title, '[ร่าง]') !== 0) {
            $title = '[ร่าง] ' . $title;
        }

        // parse dates
        $startDate = $form->Form_start_date;
        if (isset($payload['startDate']) && trim((string)($payload['startDate'] ?? '')) !== '') {
            try {
                $dt = Carbon::parse($payload['startDate'])->timezone('Asia/Bangkok');
                $startDate = $dt->format('Y-m-d H:i:s');
            } catch (\Exception $e) {
                $startDate = $form->Form_start_date;
            }
        }
        $endDate = $form->Form_end_date;
        if (array_key_exists('endDate', $payload)) {
            $endDateRaw = $payload['endDate'];
            if ($endDateRaw === null || trim((string)$endDateRaw) === '') {
                $endDate = null;
            } else {
                try {
                    $dt = Carbon::parse($endDateRaw)->timezone('Asia/Bangkok');
                    $endDate = $dt->format('Y-m-d H:i:s');
                } catch (\Exception $e) {
                    $endDate = $form->Form_end_date;
                }
            }
        }

        // If requested active but start date is in the future, mark pending (2)
        if ($statusStr === 'active') {
            try {
                $startCheck = Carbon::parse($startDate, 'Asia/Bangkok')->timezone('Asia/Bangkok');
                if ($startCheck->gt($this->nowLocal)) {
                    $statusNum = 2; // pending/scheduled
                } else {
                    $statusNum = 1; // active now
                }
            } catch (\Exception $e) {
                $statusNum = 1;
            }
        }

        try {
            DB::beginTransaction();

            $form->Form_name = $title;
            $form->Form_status = $statusNum;
            $form->Form_limit = intval($payload['limit'] ?? $form->Form_limit ?? 0);
            $form->Form_start_date = $startDate;
            $form->Form_end_date = $endDate;
            $form->Form_json = $formJson;
            // update optional course field if provided
            if (array_key_exists('course', $payload)) {
                $form->course = $payload['course'];
            }
            if ($currentUserRole === 'Super Admin') {
                $ownerInput = $payload['owner_id'] ?? ($request->input('owner_id') ?? null);
                if ($ownerInput !== null && is_numeric($ownerInput)) {
                    $candidate = (int)$ownerInput;
                    if (User::where('User_id', $candidate)->exists()) {
                        $form->User_id = $candidate;
                    }
                }
            }
            $form->save();

            // Refresh automatic status based on updated dates/limits.
            // This ensures that extending the end date re-opens a form if appropriate.
            try {
                $this->ensureFormStatusUpToDate($form);
            } catch (\Exception $e) {
                Log::warning('Failed to refresh form status after update: ' . $e->getMessage());
            }

            // sync roles
            $roleInput = $payload['role'] ?? ($request->input('role') ?? null);
            try {
                if ($roleInput !== null && strtolower((string)$roleInput) !== 'all') {
                    $roleIds = [];
                    if (is_array($roleInput)) {
                        foreach ($roleInput as $r) {
                            if (is_numeric($r)) $role = Role::find(intval($r));
                            else $role = Role::where('Role_name', $r)->first();
                            if ($role) $roleIds[] = $role->Role_id;
                        }
                    } else {
                        if (is_numeric($roleInput)) $role = Role::find(intval($roleInput));
                        else $role = Role::where('Role_name', $roleInput)->first();
                        if ($role) $roleIds[] = $role->Role_id;
                    }
                    if (!empty($roleIds)) $form->roles()->sync(array_values(array_unique($roleIds)));
                } else {
                    $form->roles()->detach();
                }
            } catch (\Exception $e) {
                Log::warning('Failed to sync form roles during update: ' . $e->getMessage());
            }

            DB::commit();
            return response()->json(['success' => true, 'id' => $form->Form_id, 'uuid' => $form->Form_uuid], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to update form: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to update form', 'exception' => $e->getMessage()], 500);
        }
    }

    /**
     * อัปโหลดรูปภาพจากหน้า Builder (ผู้สร้างแบบประเมิน)
     * คืออะไร: รับไฟล์รูปภาพแล้วเก็บลง storage (public/uploads) และคืน URL สำหรับแสดงผล
     * ทำไม: ให้ผู้ใช้แทรกรูปหัวกระดาษ/รูปประกอบลงในธีมของแบบประเมินได้
     */
    public function uploadMedia(Request $request)
    {
        $request->validate([
            'file' => 'required|image|max:10240', // 10MB max
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            // Store in storage/app/public/uploads -> public/storage/uploads
            $path = $file->store('uploads', 'public');
            return response()->json(['url' => asset('storage/' . $path)]);
        }

        return response()->json(['error' => 'No file uploaded'], 400);
    }

    /**
     * อัปโหลดไฟล์จากผู้ตอบ (Public/Guest)
     * คืออะไร: รับไฟล์แนบจากผู้ตอบคำถามและเก็บไว้ที่ public/uploads/responses
     * ทำไม: รองรับคำถามประเภทแนบไฟล์ เช่น ส่งงาน/หลักฐาน
     */
    public function uploadFile(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:20480', // 20MB max
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            // Store in text_files or uploads
            $path = $file->store('uploads/responses', 'public');
            return response()->json([
                'url' => asset('storage/' . $path),
                'name' => $file->getClientOriginalName()
            ]);
        }

        return response()->json(['error' => 'No file uploaded'], 400);
    }


    /**
     * โคลนแบบประเมิน (สร้างสำเนาเป็นร่างในชื่อเดิม + “(สำเนา)”)
     * คืออะไร: คัดลอกโครงสร้างคำถาม/ตัวเลือก/บทบาท ไปยังฟอร์มใหม่สำหรับแก้ไขต่อ
     * ทำไม: ประหยัดเวลาเมื่อสร้างฟอร์มคล้ายเดิม และล็อคสิทธิ์ตามบทบาทผู้ใช้
     */
    public function cloneForm(Request $request, $uuid)
    {
        // หาแบบประเมินต้นฉบับ
        $originalForm = Form::where('Form_uuid', $uuid)->firstOrFail();
        $currentUser = Auth::user();
        $currentUserRole = optional($currentUser)->role->Role_name ?? null;
        $formOwnerRole = optional(optional($originalForm)->user)->role->Role_name ?? null;
        $canClone = false;
        if ($currentUserRole === 'Super Admin') {
            $canClone = true;
        } elseif ($currentUserRole === 'Admin') {
            if ($originalForm && $originalForm->User_id === ($currentUser->User_id ?? null) && $formOwnerRole !== 'Super Admin') {
                $canClone = true;
            }
        }
        if (!$canClone) {
            return redirect()->back()->with('error', 'คุณไม่มีสิทธิ์โคลนแบบประเมินนี้');
        }
        
        // ดึง JSON ของแบบประเมิน (มีคำถามและ choices ทั้งหมด)
        $formJson = $originalForm->Form_json;
        
        try {
            DB::beginTransaction();

            $newForm = Form::create([
                'Form_name' => '[ร่าง] ' . $originalForm->Form_name . ' (สำเนา)',
                'Form_status' => 3,
                'Form_limit' => $originalForm->Form_limit,
                'Form_start_date' => null,
                'Form_end_date' => null,
                'Form_create_at' => now(),
                'User_id' => $currentUser->User_id ?? null,
                'Form_json' => $formJson,
                'course' => $originalForm->course,
            ]);
            
            $roleIds = $originalForm->roles()->pluck('Role.Role_id')->toArray(); // ดึงเฉพาะ id จาก pivot เพื่อ sync ตรง ๆ
            if (!empty($roleIds)) {
                $newForm->roles()->sync($roleIds);
            }
            
            Log::info('Form cloned', [
                'original_uuid' => $uuid,
                'new_uuid' => $newForm->Form_uuid,
                'user_id' => $currentUser->User_id ?? null
            ]);

            DB::commit();
            
            return redirect()->route('Form.edit', $newForm->Form_uuid)->with('success', 'โคลนแบบประเมินสำเร็จ');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to clone form: ' . $e->getMessage());
            return redirect()->back()->with('error', 'ไม่สามารถโคลนแบบประเมินได้');
        }
    }
}
