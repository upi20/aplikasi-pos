<?php

namespace App\Models\Product;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Support\Facades\Cache;

class Articles extends Model
{
    use HasFactory, Sluggable, Loggable;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'date',
        'link',
        'show',
    ];

    protected $primaryKey = 'id';
    protected $table = 'articles';
    const tableName = 'articles';
    const feCacheKey = 'feArticles';
    const settingKey = 'setting.articles';

    public function sluggable(): array
    {
        return ['slug' => ['source' => 'title']];
    }

    public static function getFeViewData()
    {
        return Cache::rememberForever(static::feCacheKey, function () {
            return static::orderBy('date', 'desc')->get();
        });
    }

    public static function feClearCache()
    {
        return Cache::pull(static::feCacheKey);
    }
}
