<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ruangan extends Model
{
    protected $fillable = [
        'kode',
        'nama',
        'gedung',
        'kapasitas',
        'tipe',
        'link_meeting',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'kapasitas' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function sidangs(): HasMany
    {
        return $this->hasMany(Sidang::class, 'ruangan_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
