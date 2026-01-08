<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlatMedis extends Model
{
    // Memberitahu Laravel bahwa model ini menggunakan tabel alat_medis
    protected $table = 'alat_medis';

    // Daftar kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'nama',
        'tipe',
        'lokasi',
        'kondisi',
    ];
}