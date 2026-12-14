<?php

namespace App\Models;

use App\Support\ProdiUpi;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';
    protected $primaryKey = 'id_mahasiswa';
    public $timestamps = false;

    protected $fillable = ['id_user', 'nim', 'nama', 'prodi', 'no_telp'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function keanggotaans()
    {
        return $this->hasMany(Keanggotaan::class, 'id_mahasiswa', 'id_mahasiswa');
    }

    public function partisipasis()
    {
        return $this->hasMany(Partisipasi::class, 'id_mahasiswa', 'id_mahasiswa');
    }

    public function ukmPengurus()
    {
        return $this->keanggotaans()
            ->with('ukm')
            ->where('status', 'aktif')
            ->where('jabatan', '<>', 'Anggota Biasa')
            ->get();
    }

    public function isPengurus(): bool
    {
        return $this->keanggotaans()
            ->where('status', 'aktif')
            ->where('jabatan', '<>', 'Anggota Biasa')
            ->exists();
    }

    public function getFakultasAttribute(): string
    {
        return ProdiUpi::getFakultas($this->prodi);
    }
}
