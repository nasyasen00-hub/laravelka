<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Article extends Model
{
    use HasFactory;

    const PER_PAGE = 5;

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

    # удалить из кэша список статей: главную страницу и все страницы пагинации
    public static function forgetIndexCache(): void
    {
        $lastPage = max(1, (int) ceil(static::count() / self::PER_PAGE));

        for ($page = 1; $page <= $lastPage; $page++) {
            Cache::forget("articles_page_{$page}");
        }
    }
}
