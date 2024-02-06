<?php

namespace App\Models\BiayaPasangBaru;

use App\Models\Bangsang;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BangsangPaket extends Model
{
    use HasFactory;

    protected $table = "bpb_bangsang_paket";
    protected $fillable = [
        "paket_id",
        "bangsang_id",
        "harga",
    ];

    public function paket()
    {
        return $this->belongsTo(Paket::class, 'paket_id', 'id');
    }

    public function bangsang()
    {
        return $this->belongsTo(Bangsang::class, 'bangsang_id', 'id');
    }
    
}
