<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stand extends Model
{
    protected $fillable = [
        'event_id',
        'nomor',
        'status',
        'harga',
        'sisi',
        'urutan',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function sewaStands()
    {
        return $this->hasMany(SewaStand::class);
    }

    // Current active tenant
    public function penyewa()
    {
        return $this->hasOne(SewaStand::class)->latestOfMany();
    }
}
