<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $table = 'blogs';

    protected $fillable = [
        'title',
        'category',
        'description',
        'image',
        'status',
    ];

    public function categoryRelation()
    {
        return $this->belongsTo(BlogCategory::class, 'category');
    }

    // Example: get image URL if stored as a path
    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
}
