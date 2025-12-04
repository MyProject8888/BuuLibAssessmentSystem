<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    protected $table = 'Status';       // ชื่อตารางใน DB
    protected $primaryKey = 'Status_id'; // ชื่อ Primary Key
    public $timestamps = false;        // ปิด timestamps เพราะตารางนี้ไม่มี created_at/updated_at

    protected $fillable = ['Status_name'];
}
