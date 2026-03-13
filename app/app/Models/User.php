<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Model: User (ผู้ใช้งานระบบ)
 *
 * ใช้สำหรับจัดการข้อมูลผู้ใช้ในระบบประเมินผล
 * สืบทอดจาก Authenticatable เพื่อรองรับระบบ Login ของ Laravel
 *
 * ความสัมพันธ์:
 *  - belongsTo  Role  → ผู้ใช้แต่ละคนมี 1 บทบาท (admin, user, ...)
 *  - hasMany    Form  → ผู้ใช้ 1 คนสร้างแบบประเมินได้หลายฟอร์ม
 *
 * ตาราง: User
 * Primary Key: User_id
 */
class User extends Authenticatable
{
    use Notifiable;

    // =============================================
    // การตั้งค่าตาราง (Table Configuration)
    // =============================================

    protected $table      = 'User';       // ชื่อตารางในฐานข้อมูล
    protected $primaryKey = 'User_id';    // ชื่อ Primary Key
    public $timestamps    = false;        // ปิด timestamps อัตโนมัติ (ใช้ User_created_at แทน)

    // =============================================
    // ฟิลด์ที่อนุญาตให้ Mass Assignment (fillable)
    // =============================================

    protected $fillable = [
        'User_name',        // ชื่อผู้ใช้
        'User_Email',       // อีเมลผู้ใช้
        'User_password',    // รหัสผ่าน (เก็บแบบ hash)
        'Role_id',          // FK → ตาราง Role (บทบาทผู้ใช้)
        'User_status',      // สถานะผู้ใช้ (เช่น active, inactive)
        'User_type',        // ประเภทผู้ใช้
        'User_created_at',  // วันที่สร้างบัญชี (จัดการเอง ไม่ใช้ timestamps)
        'is_hidden',        // ซ่อนผู้ใช้หรือไม่ (soft hide แทนการลบ)
        'login_type',       // ประเภทการเข้าสู่ระบบ (เช่น local, buu_oauth)
    ];

    // =============================================
    // Type Casting & Hidden Fields
    // =============================================

    /** แปลงค่าอัตโนมัติเมื่อดึงข้อมูล */
    protected $casts = [
        'is_hidden' => 'boolean',   // แปลง 0/1 เป็น true/false
    ];

    /** ฟิลด์ที่ซ่อนเมื่อแปลงเป็น JSON/Array (ป้องกันรหัสผ่านหลุด) */
    protected $hidden = ['User_password'];

    // =============================================
    // Authentication Override
    // =============================================

    /**
     * บอก Laravel ว่าใช้ฟิลด์ไหนเป็นรหัสผ่าน
     * (ค่าเริ่มต้นของ Laravel คือ 'password' แต่เราใช้ 'User_password')
     */
    public function getAuthPassword()
    {
        return $this->User_password;
    }

    // =============================================
    // Relationships (ความสัมพันธ์กับตารางอื่น)
    // =============================================

    /**
     * ผู้ใช้แต่ละคนมี 1 บทบาท (Role)
     * เช่น admin, อาจารย์, นักศึกษา
     *
     * ใช้งาน: $user->role->Role_name
     */
    public function role()
    {
        return $this->belongsTo(Role::class, 'Role_id', 'Role_id');
    }

    /**
     * ผู้ใช้ 1 คนสามารถสร้างแบบประเมิน (Form) ได้หลายฟอร์ม
     *
     * ใช้งาน: $user->forms
     */
    public function forms()
    {
        return $this->hasMany(Form::class, 'User_id', 'User_id');
    }

    // =============================================
    // Helper Methods (เมธอดช่วยเหลือ)
    // =============================================

    /**
     * ตรวจสอบว่าผู้ใช้มีแบบประเมินที่สร้างไว้หรือไม่
     *
     * ใช้งาน: if ($user->hasForms()) { ... }
     *
     * @return bool true = มีฟอร์มอย่างน้อย 1 รายการ
     */
    public function hasForms(): bool
    {
        return $this->forms()->exists();
    }

    // =============================================
    // Query Scopes (ใช้กรองข้อมูลแบบ reusable)
    // =============================================

    /**
     * กรองเฉพาะผู้ใช้ที่ "ไม่ถูกซ่อน" (ยังใช้งานอยู่)
     *
     * ใช้งาน: User::visible()->get()
     */
    public function scopeVisible($query)
    {
        return $query->where('is_hidden', 0);
    }

    /**
     * กรองเฉพาะผู้ใช้ที่ "ถูกซ่อน" (ถูกปิดการใช้งาน)
     *
     * ใช้งาน: User::hidden()->get()
     */
    public function scopeHidden($query)
    {
        return $query->where('is_hidden', 1);
    }

    // =============================================
    // External API Methods (เชื่อมต่อ API ภายนอก)
    // =============================================
    // ใช้สำหรับเชื่อมต่อระบบ Login ของ มหาวิทยาลัยบูรพา (BUU)
    // ผ่าน Kong API Gateway (https://kong-dev.buu.ac.th)
    // =============================================

    /**
     * ขอ OAuth2 Token จาก Kong API Gateway
     *
     * ขั้นตอน: เรียกก่อน APILoginBuu() เพื่อรับ access_token
     * แล้วนำ token ไปใช้ในขั้นตอนถัดไป
     *
     * @param  string $API_PATH      เส้นทาง API บน Kong (เช่น "buu-api")
     * @param  string $Scope         สิทธิ์ที่ต้องการ (ขึ้นกับเส้น API)
     * @param  string $ProvisionKey  Provision Key สำหรับยืนยันตัวตน
     * @return array                 ผลลัพธ์จาก API (มี access_token, token_type, ...)
     */
    public static function API_Oauth2($API_PATH, $Scope, $ProvisionKey)
    {
        $curl = curl_init();

        $data = [
            "client_secret"      => "N8GN1Zt8bycD7yr5u6cbPbli0y7PLFoJ",
            "client_id"          => "BUdFfs37mGF37xXXPKbyW5PldlR9rrvr",
            "grant_type"         => "password",
            "scope"              => $Scope,
            "provision_key"      => $ProvisionKey,
            "authenticated_userid" => "library-assess"
        ];

        curl_setopt_array($curl, [
            CURLOPT_URL            => "https://kong-dev.buu.ac.th/$API_PATH/oauth2/token",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($data),
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Accept: application/json',
            ],
        ]);

        $response = curl_exec($curl);
        $data     = json_decode($response, true);
        curl_close($curl);

        return $data;
    }

    /**
     * เรียก API Login ของ มหาวิทยาลัยบูรพา (BUU)
     *
     * ใช้ตรวจสอบ username/password กับระบบของมหาวิทยาลัย
     * ต้องส่ง token ที่ได้จาก API_Oauth2() มาด้วย
     *
     * @param  string $API_PATH  เส้นทาง API บน Kong
     * @param  string $username  ชื่อผู้ใช้ (รหัสนักศึกษา/บุคลากร)
     * @param  string $password  รหัสผ่าน
     * @param  string $token     access_token ที่ได้จาก API_Oauth2()
     * @return array             ผลลัพธ์จาก API (ข้อมูลผู้ใช้ หรือ error)
     */
    public static function APILoginBuu($API_PATH, $username, $password, $token)
    {
        $curl = curl_init();

        $data = [
            "username" => $username,
            "password" => $password,
            "secret"   => false,
        ];

        curl_setopt_array($curl, [
            CURLOPT_URL            => "https://kong-dev.buu.ac.th/$API_PATH",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($data),
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Accept: application/json',
                'Authorization: Bearer ' . $token,
            ],
        ]);

        $response = curl_exec($curl);
        $data     = json_decode($response, true);
        curl_close($curl);

        return $data;
    }
}
