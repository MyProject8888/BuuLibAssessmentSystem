<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Response extends Model
{
    protected $table = 'Response';
    protected $primaryKey = 'Response_id';
    public $timestamps = false;

    // Allow storing transient guest identifier for anonymous submissions
    protected $fillable = ['User_id', 'Form_id', 'Time', 'guest_identifier', 'ip_address', 'enroll'];

    protected $casts = [
        'Time' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'User_id', 'User_id')
            ->withDefault(['User_name' => 'Guest']);
    }

    public function form()
    {
        return $this->belongsTo(Form::class, 'Form_id', 'Form_id');
    }

    public function answers()
    {
        return $this->hasMany(Answer::class, 'Response_id', 'Response_id');
    }
}
