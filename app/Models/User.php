<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'user';
    protected $primaryKey = 'id_user';
    public $timestamps = false;

    protected $fillable = ['username', 'email', 'password', 'role'];

    protected $hidden = ['password'];

    public function admin()
    {
        return $this->hasOne(Admin::class, 'id_user', 'id_user');
    }

    public function dosen()
    {
        return $this->hasOne(Dosen::class, 'id_user', 'id_user');
    }

    public function mahasiswa()
    {
        return $this->hasOne(Mahasiswa::class, 'id_user', 'id_user');
    }

    public function lombas()
    {
        return $this->hasMany(Lomba::class, 'id_user', 'id_user');
    }

    public function profile()
    {
        return match ($this->role) {
            'admin' => $this->admin,
            'dosen' => $this->dosen,
            'mahasiswa' => $this->mahasiswa,
            default => null,
        };
    }

    public function namaTampil(): string
    {
        return $this->profile()?->nama ?? $this->username;
    }
}
