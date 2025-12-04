<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'Role';
    protected $primaryKey = 'Role_id';
    public $timestamps = false;

    protected $fillable = ['Role_name'];

    public function users()
    {
        return $this->hasMany(User::class, 'Role_id', 'Role_id');
    }

    // เชื่อม Many-to-Many กับ Form
    public function forms()
    {
        return $this->belongsToMany(Form::class, 'Form_Role_Assignment', 'Role_id', 'Form_id');
    }
}