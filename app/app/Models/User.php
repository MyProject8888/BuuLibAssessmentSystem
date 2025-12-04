<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; // แนะนำให้ใส่เพิ่มเพื่อใช้ Factory ได้สะดวก

class User extends Model
{
    use HasFactory;

    protected $table = 'User';
    protected $primaryKey = 'User_id';
    public $timestamps = false; // เราใช้ User_created_at ตัวเดียว Laravel จึงไม่ต้องดูแล timestamps อัตโนมัติ

    protected $fillable = [
        'User_name',
        'User_Email',
        'User_password',
        'User_type',      // <--- อย่าลืมตัวนี้
        'Role_id',
        'Status_id',
        'User_created_at'
    ];

    // ความสัมพันธ์: ผู้ใช้นี้มีสถานะอะไร?
    public function status()
    {
        return $this->belongsTo(Status::class, 'Status_id', 'Status_id');
    }

    // ความสัมพันธ์: ผู้ใช้นี้มีบทบาทอะไร?
    public function role()
    {
        return $this->belongsTo(Role::class, 'Role_id', 'Role_id');
    }
}
