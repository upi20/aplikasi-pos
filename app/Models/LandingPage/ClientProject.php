<?php

namespace App\Models\LandingPage;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class ClientProject extends Model
{
    use HasFactory, Loggable, Sluggable;

    protected $fillable = [
        'client_id',
        'urutan',
        'title',
        'slug',
        'foto',
        'venue',
        'audience',
        'content',
        'talent',
        'date',
    ];

    protected $appends = [
        'foto_url'
    ];

    protected $primaryKey = 'id';
    protected $table = 'landing_page_client_project';
    const tableName = 'landing_page_client_project';
    const image_folder = '/upload/landing_page/client/project';
    const feCacheKey = 'landingPageClientProject';
    const settingKey = 'setting.landing_page.client.project';

    public function sluggable(): array
    {
        return ['slug' => ['source' => ['client.title', 'title']]];
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id', 'id');
    }

    public function fotoUrl()
    {
        $foto = $this->attributes['foto'];
        return $foto ? url(static::image_folder . '/' . $foto) : asset('default.png');
    }

    public function getfotoUrlAttribute()
    {
        $foto = $this->foto;
        return $foto ? url(static::image_folder . '/' . $foto) : asset('default.png');
    }

    public static function getFeViewData()
    {
        return Cache::rememberForever(static::feCacheKey, function () {
            return static::with('client')->orderBy('date', 'desc')->get();
        });
    }

    public static function feClearCache()
    {
        Client::feClearCache();
        return Cache::pull(static::feCacheKey);
    }

    public static function perbaiki_urutan($client_id)
    {
        DB::beginTransaction();
        $details = static::whereClientId($client_id)->orderBy('urutan')->get();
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
