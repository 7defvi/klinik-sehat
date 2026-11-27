<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diagnosis extends Model
{
    protected $table = 'diagnoses';

    protected $fillable = [
        'id_diagnosis',
        'kode_icd',
        'nama_diagnosis',
    ];
}
