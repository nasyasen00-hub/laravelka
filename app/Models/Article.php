<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'preview_image',
        'full_image',
    ];
    
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}

