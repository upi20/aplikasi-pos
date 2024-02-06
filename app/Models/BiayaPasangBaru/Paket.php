<?php

namespace App\Models\BiayaPasangBaru;

use App\Models\MasterBesaranKapasitas;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    use HasFactory;

    protected $table = "bpb_paket";
    protected $fillable = [
        "kapasitas_id",
        "name",
        "harga_batas_bawah",
    ];

    public function komponen()
    {
        return $this->hasMany(PaketKomponen::class, 'paket_id', 'id');
    }

    public function kapasitas()
    {
        return $this->belongsTo(MasterBesaranKapasitas::class, 'kapasitas_id', 'id');
    }
}
