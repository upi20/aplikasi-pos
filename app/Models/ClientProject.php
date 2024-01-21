<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ClientProject extends Model
{
    use HasFactory, Loggable, Sluggable;

    protected $fillable = [
        'client_id',
        'urutan',
        'title',
        'slug',
        'foto',
    ];

    protected $primaryKey = 'id';
    protected $table = 'client_project';
    const tableName = 'client_project';
    const image_folder = '/upload/client/project';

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
        Client::feClearCache();

        return $details;
    }
}
