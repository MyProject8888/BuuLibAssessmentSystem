<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    protected $table = 'Answers'; // ชี้ไปที่ตาราง Answers (พหูพจน์)
    protected $primaryKey = 'Answer_id';
    public $timestamps = false;

    protected $fillable = ['Response_id', 'Question_id', 'Answer_text'];

    public function response()
    {
        return $this->belongsTo(Response::class, 'Response_id', 'Response_id');
    }

    public function question()
    {
        return $this->belongsTo(Question::class, 'Question_id', 'Question_id');
    }
}