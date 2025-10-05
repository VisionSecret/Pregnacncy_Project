<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class Admin extends Authenticatable
{
    use Notifiable, HasRoles;
    // 👇 Guard name must match `config/auth.php`
    protected $guard_name = 'admin';

    protected $fillable = [
        'username',
        'first_name',
        'last_name',
        'designation',
        'bio_data',
        'email',
        'password',
        'status',
        'type',
        'photo',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
