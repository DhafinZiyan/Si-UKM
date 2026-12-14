<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $table = 'dosen';
    protected $primaryKey = 'id_dosen';
    public $timestamps = false;

    protected $fillable = ['id_user', 'nip', 'nama', 'no_telp'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function ukms()
    {
        return $this->hasMany(Ukm::class, 'id_dosen', 'id_dosen');
    }

    public function partisipasiDivalidasi()
    {
        return $this->hasMany(Partisipasi::class, 'divalidasi_oleh', 'id_dosen');
    }
}
