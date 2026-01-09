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
        'is_hidden'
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
}
