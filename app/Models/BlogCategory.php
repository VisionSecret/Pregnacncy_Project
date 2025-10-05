<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogCategory extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image',
        'status',
    ];

    public function getImageUrlAttribute()
    {
        return $this->image ? asset($this->image) : null;
    }
}
