<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SewaStand extends Model
{
    protected $fillable = [
        'user_id',
        'stand_id',
        'event_id',
        'tanggal_pesan',
        'jumlah_bayar',
        'status_pembayaran',
        'bukti_bayar',
    ];

    protected $casts = [
        'tanggal_pesan' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function stand()
    {
        return $this->belongsTo(Stand::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status_pembayaran) {
            'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
            'lunas'               => 'Lunas',
            'ditolak'             => 'Ditolak',
            default               => ucfirst($this->status_pembayaran),
        };
    }
}
