<?php

namespace App\Models\BiayaPasangBaru;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaketKomponen extends Model
{
    use HasFactory;

    protected $table = "bpb_paket_komponent";
    protected $fillable = [
        "paket_id",
        "komponen_id",
        "jumlah_barang",
    ];

    public function paket()
    {
        return $this->belongsTo(Paket::class, 'paket_id', 'id');
    }

    public function komponen()
    {
        return $this->belongsTo(Komponen::class, 'komponen_id', 'id');
    }
}
