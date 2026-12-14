<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $fillable = [
        'user_id',
        'fnb_user_id',
        'courier_user_id',
        'status',
        'metode_pengiriman',
        'alamat_pengiriman',
        'jarak',
        'total_berat_makanan',
        'nama_penerima',
        'ongkir',
        'total_harga',
        'rating_ulasan',
    ];

    /**
     * Hitung poin courier berdasarkan jarak bulat (angka desimal dibuang sebelum dihitung):
     * Minimal 5 poin untuk <= 1 km, lalu +2.5 poin per km berikutnya.
     * Contoh: 4.9 km -> 4 km -> 5 + 2.5 * 3 = 12.5 poin.
     */
    public static function calculateCourierPoints(float $jarakKm): float
    {
        $jarakBulat = max(1, (int) floor($jarakKm));
        return round(5.0 + (($jarakBulat - 1) * 2.5), 1);
    }

    public function restoran()
    {
        return $this->belongsTo(Restoran::class);
    }

    public function fnbOwner()
    {
        return $this->belongsTo(User::class, 'fnb_user_id');
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function itemPesanans()
    {
        return $this->hasMany(ItemPesanan::class);
    }
}
