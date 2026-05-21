<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $fillable = [
        'user_id',
        'nama',
        'deskripsi',
        'harga',
        'kategori',
        'stok',
        'foto',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
