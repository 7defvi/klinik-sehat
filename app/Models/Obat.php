<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    protected $table = 'obat';

    protected $fillable = [
        'id_obat',
        'nama_obat',
        'satuan',
        'stok',
        'harga',
    ];
}
