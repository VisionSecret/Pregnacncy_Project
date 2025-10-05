<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BabyList extends Model
{
    protected $fillable = [
        'mother_id',
        'name',
        'photo',
        'baby_serial',
        'gender',
        'birth_date',
        'first_move',
        'first_heartbeat',
    ];

    public function mother()
    {
        return $this->belongsTo(User::class);
    }
}
