<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use HasFactory, Loggable;
    protected $fillable = [
        'key',
        'value',
    ];

    protected $primaryKey = 'id';
    protected $table = 'settings';
    const tableName = 'settings';
    const cacheKey = 'setting.';

    public static function set(string $key, string|int|bool $value): void
    {
        $setting = static::where('key', $key)->first();
        if (is_null($setting)) {
            $setting = new static();
            $setting->key = $key;
        }

        $setting->value = is_string($value) ? str_replace('&nbsp;', '', $value) : $value;
        $setting->save();

        $cacheKey = static::cacheKey . $key;

        // delete cache
        Cache::pull($cacheKey);

        // save to cache
        Cache::rememberForever($cacheKey, fn () => $setting);
    }

    public static function get(string $key, string|int|bool $default = null): Setting|string|int|bool|null
    {
        $cacheKey = static::cacheKey . $key;
        $get = Cache::rememberForever($cacheKey, fn () => static::where('key', $key)->first());

        if ($get !== null) $get = $get->value;

        return $get ?? $default;
    }
}
