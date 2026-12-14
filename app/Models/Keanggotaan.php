<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keanggotaan extends Model
{
    protected $table = 'keanggotaan';
    protected $primaryKey = 'id_keanggotaan';
    public $timestamps = false;

    protected $fillable = [
        'id_mahasiswa',
        'id_ukm',
        'jabatan',
        'status',
        'tanggal_daftar',
        'diproses_oleh',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa', 'id_mahasiswa');
    }

    public function ukm()
    {
        return $this->belongsTo(Ukm::class, 'id_ukm', 'id_ukm');
    }

    public function pemroses()
    {
        return $this->belongsTo(Mahasiswa::class, 'diproses_oleh', 'id_mahasiswa');
    }
}
