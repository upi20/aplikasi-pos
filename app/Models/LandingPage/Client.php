<?php

namespace App\Models\LandingPage;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Support\Facades\Cache;

class Client extends Model
{
    use HasFactory, Sluggable, Loggable;

    protected $fillable = [
        'urutan',
        'title',
        'slug',
        'foto',
    ];

    protected $primaryKey = 'id';
    protected $table = 'landing_page_clients';
    const tableName = 'landing_page_clients';
    const feCacheKey = 'landingPageClient';
    const settingKey = 'setting.landing_page.client';
    const image_folder = '/upload/landing_page/client';

    protected $appends = ['foto_link'];

    public function sluggable(): array
    {
        return ['slug' => ['source' => 'title']];
    }

    public function projects()
    {
        return $this->hasMany(ClientProject::class, 'client_id', 'id');
    }

    public function fotoUrl()
    {
        $foto = $this->attributes['foto'];
        return $foto ? url(static::image_folder . '/' . $foto) : asset('default.png');
    }

    public function getFotoLinkAttribute()
    {
        $foto = isset($this->attributes['foto']) ? $this->attributes['foto'] : '';
        return $foto ? url(static::image_folder . '/' . $foto) : asset('default.png');
    }

    public static function getFeViewData()
    {
        return Cache::rememberForever(static::feCacheKey, function () {
            return static::with(['projects' => function ($query) {
                $query->orderBy('urutan');
            }])->orderBy('urutan')->get();
        });
    }

    public static function feClearCache()
    {
        ClientProject::feClearCache();
        ClientGalery::feClearCache();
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
