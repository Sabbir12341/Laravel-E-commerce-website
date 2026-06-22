<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class venders extends Model
{
    //
    protected $fillable = [
    'full_name',
    'phone',
    'email',
    'password',
    'address',
    ];
}