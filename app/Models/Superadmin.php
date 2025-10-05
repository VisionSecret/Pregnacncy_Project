<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class Superadmin extends Authenticatable
{
    use Notifiable, HasRoles;

    protected $guard_name = 'superadmin';

    protected $fillable = [
        'social_id',
        'username',
        'first_name',
        'last_name',
        'age',
        'dob',
        'gender',
        'photo',
        'social_photo',
        'child_number',
        'edd_date',
        'edd_calculation_type',
        'pregnancy_week',
        'is_active',
        'status',
        'phone',
        'email',
        'password',
        'language',
        'country',
        'pregnancy_loss',
        'baby_already_born',
        'login_type',
        'user_type',
        'is_email_confirmed',
        'is_profile_complete',
    ];

    protected $hidden = [
        'password',
    ];
}
