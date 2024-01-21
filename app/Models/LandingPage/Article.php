<?php

namespace App\Models\LandingPage;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Support\Facades\Cache;

class Article extends Model
{
    use HasFactory, Sluggable, Loggable;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'date',
        'link',
    ];

    protected $primaryKey = 'id';
    protected $table = 'landing_page_articles';
    const tableName = 'landing_page_articles';
    const feCacheKey = 'landingPageArticle';
    const settingKey = 'setting.landing_page.articles';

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
