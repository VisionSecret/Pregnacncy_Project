<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class Doctor extends Authenticatable
{
    use Notifiable, HasRoles;

    // 👇 Guard name must match `config/auth.php`
    protected $guard_name = 'doctor';

    protected $fillable = [
        'username',
        'first_name',
        'last_name',
        'email',
        'password',
        'designation',
        'hospital',
        'bio_data',
        'experience_years',
        'joined_date',
        'availability',
        'status',
        'photo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'availability' => 'array',
        'joined_date' => 'date',
    ];
}
