<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tindakan extends Model
{
    protected $table = 'tindakans';

    protected $fillable = [
        'id_tindakan',
        'nama_tindakan',
        'tarif',
    ];
}
