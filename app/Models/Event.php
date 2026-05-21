<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'nama',
        'deskripsi',
        'lokasi',
        'nama_jalan',
        'alamat',
        'tanggal_mulai',
        'tanggal_selesai',
        'penyelenggara',
        'poster',
        'harga_stand',
        'status',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function stands()
    {
        return $this->hasMany(Stand::class);
    }

    public function sewaStands()
    {
        return $this->hasMany(SewaStand::class);
    }

    // Helper: tanggal range formatted
    public function getTanggalRangeAttribute(): string
    {
        if ($this->tanggal_mulai->format('Y-m') === $this->tanggal_selesai->format('Y-m')) {
            return $this->tanggal_mulai->format('j') . '–' . $this->tanggal_selesai->format('j F Y');
        }
        return $this->tanggal_mulai->format('j F') . ' – ' . $this->tanggal_selesai->format('j F Y');
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'akan_datang' => 'Akan Datang',
            'berlangsung' => 'Berlangsung',
            'selesai'     => 'Selesai',
            default       => ucfirst($this->status),
        };
    }
}
