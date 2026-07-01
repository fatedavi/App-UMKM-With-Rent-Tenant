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
        'layout_config',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
        'layout_config'   => 'array',
    ];

    public function stands()
    {
        return $this->hasMany(Stand::class);
    }

    public function sewaStands()
    {
        return $this->hasMany(SewaStand::class);
    }

    public function hasCustomLayout(): bool
    {
        return !is_null($this->layout_config) && isset($this->layout_config['cols']);
    }

    public function layoutCols(): int
    {
        return $this->layout_config['cols'] ?? 10;
    }

    public function layoutRows(): int
    {
        return $this->layout_config['rows'] ?? 10;
    }

    public function layoutCellSize(): int
    {
        return $this->layout_config['cellSize'] ?? 80;
    }

    public function layoutCells(): array
    {
        return $this->layout_config['cells'] ?? [];
    }

    public function layoutConfig(?string $key = null): mixed
    {
        if ($key === null) {
            return $this->layout_config;
        }
        return $this->layout_config[$key] ?? null;
    }

    public function getStandAtPosition(int $row, int $col): ?Stand
    {
        $cells = $this->layoutCells();
        $key = "{$row}-{$col}";

        if (!isset($cells[$key]) || $cells[$key]['type'] !== 'stand') {
            return null;
        }

        return $this->stands->firstWhere('id', $cells[$key]['stand_id']);
    }

    public function getPlacedStandIds(): array
    {
        $ids = [];
        foreach ($this->layoutCells() as $cell) {
            if ($cell['type'] === 'stand') {
                $ids[] = $cell['stand_id'];
            }
        }
        return $ids;
    }

    public function getUnplacedStands()
    {
        $placedIds = $this->getPlacedStandIds();
        return $this->stands->whereNotIn('id', $placedIds);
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
