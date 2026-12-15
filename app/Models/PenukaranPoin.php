<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenukaranPoin extends Model
{
    use HasFactory;

    protected $table = 'penukaran_points';

    protected $fillable = [
        'user_id',
        'daftar_makanan_id',
        'jumlah_poin_digunakan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_poin_digunakan' => 'integer',
        ];
    }

    /**
     * Relationship with courier.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * New food redemption.
     */
    public function daftarMakanan()
    {
        return $this->belongsTo(
            DaftarMakanan::class,
            'daftar_makanan_id'
        );
    }
}
