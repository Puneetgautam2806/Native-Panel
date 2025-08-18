<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'mobile',
        'profile_picture',
        'user_type',
        'department',
        'active_status',
        'remark',
    ];
}
