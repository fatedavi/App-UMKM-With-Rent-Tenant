<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'nama_toko',
        'telepon',
        'alamat',
        'status_akun',
        'foto_profil',
        'tanggal_daftar',
        'deskripsi',
        'kategori_usaha',
        'tahun_berdiri',
        'instagram',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'tanggal_daftar'    => 'date',
        ];
    }

    // Relasi
    public function pinjamans()
    {
        return $this->hasMany(Pinjaman::class);
    }

    public function sewaStands()
    {
        return $this->hasMany(SewaStand::class);
    }

    public function produks()
    {
        return $this->hasMany(Produk::class);
    }

    // Helpers
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPedagang(): bool
    {
        return $this->role === 'pedagang';
    }

    public function isAktif(): bool
    {
        return $this->status_akun === 'aktif';
    }
}
