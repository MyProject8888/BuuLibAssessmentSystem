<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    protected $table = 'Answers'; // ชี้ไปที่ตาราง Answers (พหูพจน์)
    protected $primaryKey = 'Answer_id';
    public $timestamps = false;

    protected $fillable = ['Response_id', 'Answer_text'];

    public function response()
    {
        return $this->belongsTo(Response::class, 'Response_id', 'Response_id');
    }

    public function question()
    {
        // Question table/column is not used for answers in current schema.
        return null;
    }
}