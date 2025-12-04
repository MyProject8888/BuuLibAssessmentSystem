<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'Role';
    protected $primaryKey = 'Role_id';
    public $timestamps = false;

    protected $fillable = ['Role_name'];
}
