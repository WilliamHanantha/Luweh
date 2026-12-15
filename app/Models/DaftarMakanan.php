<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DaftarMakanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'penjual_id',
        'nama_makanan',
        'image',
        'deskripsi',
        'harga',
        'stok',
        'status',
        'gambar',
        'berat_gram',
        'posted_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'posted_at' => 'datetime',
            'harga' => 'decimal:2',
            'stok' => 'integer',
            'berat_gram' => 'integer',
        ];
    }

    public function penjual()
    {
        return $this->belongsTo(User::class, 'penjual_id');
    }

    public function penukaranPoints()
    {
        return $this->hasMany(
            PenukaranPoin::class,
            'daftar_makanan_id'
        );
    }

    /**
     * Rp1.000 = 1 point.
     * Any fraction is rounded up.
     */
    public function getPoinDibutuhkanAttribute(): int
    {
        return max(
            1,
            (int) ceil((float) $this->harga / 1000)
        );
    }
}