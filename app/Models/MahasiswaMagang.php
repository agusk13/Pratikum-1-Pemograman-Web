<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MahasiswaMagang extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa_magang';

    protected $fillable = [
        'nama',
        'nim',
        'prodi',
        'instansi_tujuan',
        'tanggal_mulai',
        'tanggal_selesai',
    ];
}
