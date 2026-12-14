<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ukm extends Model
{
    protected $table = 'ukm';
    protected $primaryKey = 'id_ukm';
    public $timestamps = false;

    protected $fillable = ['id_dosen', 'nama_ukm', 'kategori', 'deskripsi'];

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'id_dosen', 'id_dosen');
    }

    public function keanggotaans()
    {
        return $this->hasMany(Keanggotaan::class, 'id_ukm', 'id_ukm');
    }

    public function anggotaAktif()
    {
        return $this->keanggotaans()
            ->with('mahasiswa')
            ->where('status', 'aktif')
            ->orderByRaw("
                CASE jabatan
                    WHEN 'Ketua Umum' THEN 1
                    WHEN 'Wakil Ketua' THEN 2
                    WHEN 'Sekretaris' THEN 3
                    WHEN 'Bendahara' THEN 4
                    ELSE IF(jabatan LIKE 'Koordinator%', 5, 6)
                END
            ");
    }

    public function kegiatans()
    {
        return $this->hasMany(Kegiatan::class, 'id_ukm', 'id_ukm');
    }

    public function lombas()
    {
        return $this->belongsToMany(Lomba::class, 'detail_lomba_ukm', 'id_ukm', 'id_lomba');
    }
}
