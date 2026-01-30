<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable; // เปลี่ยนจาก Model ปกติเพื่อให้ใช้ Login ได้
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;
    protected $table = 'User';
    protected $primaryKey = 'User_id';
    public $timestamps = false; // เพราะเราจัดการ User_created_at เอง

    protected $fillable = [
        'User_name',
        'User_Email',
        'User_password',
        'Role_id',
        'User_status',
        'User_type',
        'User_created_at',
        'is_hidden',
        'login_type',
    ];

    protected $casts = [
        'is_hidden' => 'boolean',
    ];

    protected $hidden = ['User_password']; // ซ่อนรหัสผ่านเวลาดึงข้อมูล

    public function getAuthPassword()
    {
        return $this->User_password; // บอก Laravel ว่า field password ชื่ออะไร
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'Role_id', 'Role_id');
    }

    public function forms()
    {
        return $this->hasMany(Form::class, 'User_id', 'User_id');
    }

    /**
     * ตรวจสอบว่าผู้ใช้มีแบบประเมินที่สร้างไว้หรือไม่
     */
    public function hasForms(): bool
    {
        return $this->forms()->exists();
    }

    /**
     * Scope สำหรับแสดงเฉพาะผู้ใช้ที่ไม่ถูกซ่อน
     */
    public function scopeVisible($query)
    {
        return $query->where('is_hidden', 0);
    }

    /**
     * Scope สำหรับแสดงเฉพาะผู้ใช้ที่ถูกซ่อน
     */
    public function scopeHidden($query)
    {
        return $query->where('is_hidden', 1);
    }

    public static function API_Oauth2($API_PATH, $Scope, $ProvisionKey)
    {
        // POST Request
        $curl = curl_init();
        $data = [
            "client_secret" => "N8GN1Zt8bycD7yr5u6cbPbli0y7PLFoJ",
            "client_id" => "BUdFfs37mGF37xXXPKbyW5PldlR9rrvr",
            "grant_type" => "password",
            "scope" => $Scope, //Auth ตามเส้น API ที่เรียกใช้
            "provision_key" => $ProvisionKey, // Auth ตามเส้น API ที่เรียกใช้
            "authenticated_userid" => "library-assess"
        ];

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://kong-dev.buu.ac.th/$API_PATH/oauth2/token",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Accept: application/json'
            ]
        ]);

        $response = curl_exec($curl);
        $data = json_decode($response, true);
        curl_close($curl);
        return $data;
    }

    public static function APILoginBuu($API_PATH, $username, $password, $token)
    {
        // POST Request
        $curl = curl_init();
        $data = [
            "username" => $username,
            "password" => $password,
            "secret" => false
        ];

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://kong-dev.buu.ac.th/$API_PATH",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Accept: application/json',
                'Authorization: Bearer ' . $token
            ]
        ]);

        $response = curl_exec($curl);
        $data = json_decode($response, true);
        curl_close($curl);
        return $data;
    }
}
