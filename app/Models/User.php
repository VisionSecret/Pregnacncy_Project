<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use Notifiable, HasRoles;

    // 👇 Guard name must match config/auth.php
    protected $guard_name = 'mother';

    protected $fillable = [
        'social_id',
        'username',
        'first_name',
        'last_name',
        'age',
        'gender',
        'photo',
        'social_photo',
        'child_number',
        'edd_date',
        'edd_calculation_type',
        'email',
        'password',
        'language',
        'country',
        'pregnancy_loss',
        'pregnancy_loss_date',
        'baby_already_born',
        'login_type',
        'user_type',
        'subscription',
        'password_reset_token',
        'reset_password_expire',
        'confirm_email_token',
        'is_email_confirmed',
        'is_profile_complete',
        'lmp_date',
        'deleted',
        'deleted_date',
    ];

    protected $hidden = [
        'password',
        'password_reset_token',
        'reset_password_expire',
        'confirm_email_token',
    ];

    protected $casts = [
        'edd_date'             => 'datetime',
        'pregnancy_loss_date'  => 'datetime',
        'lmp_date'             => 'datetime',
        'is_email_confirmed'   => 'boolean',
        'is_profile_complete'  => 'boolean',
        'deleted'              => 'boolean',
    ];
}
