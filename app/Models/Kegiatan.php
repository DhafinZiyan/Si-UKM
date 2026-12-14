<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $table = 'kegiatan';
    protected $primaryKey = 'id_kegiatan';
    public $timestamps = false;

    protected $fillable = ['id_ukm', 'nama_kegiatan', 'tanggal', 'lokasi', 'deskripsi'];

    public function ukm()
    {
        return $this->belongsTo(Ukm::class, 'id_ukm', 'id_ukm');
    }

    public function partisipasis()
    {
        return $this->hasMany(Partisipasi::class, 'id_kegiatan', 'id_kegiatan');
    }
}
