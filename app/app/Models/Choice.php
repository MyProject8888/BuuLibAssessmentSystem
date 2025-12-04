<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Choice extends Model
{
    protected $table = 'Choice';
    protected $primaryKey = 'Choice_id';
    public $timestamps = false;

    protected $fillable = ['Question_id', 'Choice_text', 'Value'];

    public function question()
    {
        return $this->belongsTo(Question::class, 'Question_id', 'Question_id');
    }
}