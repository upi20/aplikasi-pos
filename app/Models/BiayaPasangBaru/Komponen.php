<?php

namespace App\Models\BiayaPasangBaru;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Komponen extends Model
{
    use HasFactory;

    protected $table = "bpb_master_komponen";
    protected $fillable = [
        "nama_barang",
        "harga_barang",
        "satuan",
    ];
}
