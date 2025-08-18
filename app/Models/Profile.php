<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Profile extends Authenticatable
{
    protected $table = 'profiles';

    protected $fillable = [
        'name',
        'email',
        'mobile',
        'password',
        'user_type',
        'department',
        'active_status',
    ];

    protected $hidden = [
        'password',
    ];
}
