<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormStatus extends Model
{
    protected $table = 'Form_Status';
    protected $primaryKey = 'Status_id';
    public $timestamps = false;

    protected $fillable = ['Status_name'];

    public function forms()
    {
        return $this->hasMany(Form::class, 'Form_status', 'Status_id');
    }
}
