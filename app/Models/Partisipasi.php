<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partisipasi extends Model
{
    protected $table = 'partisipasi';
    protected $primaryKey = 'id_partisipasi';
    public $timestamps = false;

    protected $fillable = [
        'id_mahasiswa',
        'id_kegiatan',
        'id_lomba',
        'peran',
        'hasil_capaian',
        'file_sertifikat',
        'poin_skpi',
        'status',
        'diverifikasi_oleh',
        'divalidasi_oleh',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa', 'id_mahasiswa');
    }

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class, 'id_kegiatan', 'id_kegiatan');
    }

    public function lomba()
    {
        return $this->belongsTo(Lomba::class, 'id_lomba', 'id_lomba');
    }

    public function verifikator()
    {
        return $this->belongsTo(Mahasiswa::class, 'diverifikasi_oleh', 'id_mahasiswa');
    }

    public function validator()
    {
        return $this->belongsTo(Dosen::class, 'divalidasi_oleh', 'id_dosen');
    }
}
