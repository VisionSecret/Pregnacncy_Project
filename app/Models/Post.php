<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'mother_id',
        'topic',
        'title',
        'content',
        'published',
        'published_date',
        'total_reaction',
        'total_comment',
    ];

    protected $casts = [
        'published' => 'boolean',
        'published_date' => 'datetime',
        'total_reaction' => 'integer',
        'total_comment' => 'integer',
    ];

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function reactions()
    {
        return $this->hasMany(Reaction::class);
    }

    public function mother()
    {
        return $this->belongsTo(User::class, 'mother_id');
    }
}
