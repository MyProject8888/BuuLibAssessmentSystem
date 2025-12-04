<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $table = 'Question';
    protected $primaryKey = 'Question_id';
    public $timestamps = false;

    protected $fillable = [
        'Form_id', 'Question_type', 'Question_text', 'Question_required'
    ];

    public function form()
    {
        return $this->belongsTo(Form::class, 'Form_id', 'Form_id');
    }

    public function choices()
    {
        return $this->hasMany(Choice::class, 'Question_id', 'Question_id');
    }
}