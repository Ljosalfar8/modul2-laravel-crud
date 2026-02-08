<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    // KASIH TAU LARAVEL: PRIMARY KEY NYA NIM, BUKAN ID
    protected $primaryKey = 'nim';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nim',
        'nama', 
        'kelas',
        'matakuliah'
    ];
}