<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lomba extends Model
{
    protected $table = 'lomba';
    protected $primaryKey = 'id_lomba';
    public $timestamps = false;

    protected $fillable = ['id_user', 'nama_lomba', 'penyelenggara', 'tenggat_daftar', 'tautan'];

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function ukms()
    {
        return $this->belongsToMany(Ukm::class, 'detail_lomba_ukm', 'id_lomba', 'id_ukm');
    }

    public function partisipasis()
    {
        return $this->hasMany(Partisipasi::class, 'id_lomba', 'id_lomba');
    }
}
