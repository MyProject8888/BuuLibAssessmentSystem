<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Form extends Model
{
    protected $table = 'Form';
    protected $primaryKey = 'Form_id';
    public $timestamps = false;

    protected $fillable = [
        'Form_name',
        'Form_uuid',
        'Form_status',
        'Form_limit',
        'Form_start_date',
        'Form_end_date',
        'Form_create_at',
        'User_id',
        'Form_view_count',
        'Form_json',
        'course',
    ];

    // แปลง JSON อัตโนมัติเวลาดึงข้อมูล
    protected $casts = [
        'Form_json' => 'array',
        'Form_start_date' => 'datetime',
        'Form_end_date' => 'datetime',
    ];

    protected $appends = ['share_url'];

    public function user()
    {
        return $this->belongsTo(User::class, 'User_id', 'User_id');
    }

    public function questions()
    {
        return $this->hasMany(Question::class, 'Form_id', 'Form_id');
    }

    // เชื่อม Many-to-Many กับ Role (กำหนดสิทธิ์ว่า Role ไหนเห็นฟอร์มนี้บ้าง)
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'Form_Role_Assignment', 'Form_id', 'Role_id');
    }

    public function responses()
    {
        return $this->hasMany(Response::class, 'Form_id', 'Form_id');
    }

    public function getShareUrlAttribute()
    {
        return route('Form.take', $this->Form_uuid);
    }

    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->Form_uuid)) {
                $model->Form_uuid = Str::random(16);
            }
        });
    }
}
