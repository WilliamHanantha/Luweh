<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DaftarMakanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'penjual_id',
        'restoran_id',
        'nama_makanan',
        'image',
        'deskripsi',
        'harga',
        'stok',
        'status',
        'gambar',
        'berat_gram',
    ];

    public function penjual()
    {
        return $this->belongsTo(User::class, 'penjual_id');
    }
}
