<?php

namespace App\Models\LandingPage;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class Service extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'urutan',
        'title',
        'description',
    ];

    protected $primaryKey = 'id';
    protected $table = 'landing_page_services';
    const tableName = 'landing_page_services';
    const feCacheKey = 'landingPageService';
    const settingKey = 'setting.landing_page.services';

    public static function getFeViewData()
    {
        return Cache::rememberForever(static::feCacheKey, function () {
            return static::orderBy('urutan')->get();
        });
    }

    public static function feClearCache()
    {
        return Cache::pull(static::feCacheKey);
    }

    public static function perbaiki_urutan()
    {
        DB::beginTransaction();
        $details = static::orderBy('urutan')->get();
        foreach ($details as $k => $soal) {
            $soal->urutan = $k + 1;
            $soal->save();
        }

        DB::commit();

        // reset cache
        static::feClearCache();

        return $details;
    }
}
