<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Pesanan extends Model
{
    public const EXPIRE_MINUTES = 30;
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

    /**
     * Hitung total berat makanan (gram) dari total_berat_makanan atau item pesanan.
     */
    public function resolveTotalBeratGram(): int
    {
        $beratGram = (int) ($this->total_berat_makanan ?? 0);
        if ($beratGram > 0) {
            return $beratGram;
        }

        $this->loadMissing('itemPesanans.daftarMakanan');
        foreach ($this->itemPesanans as $item) {
            $beratGram += (int) $item->kuantitas * (int) ($item->daftarMakanan->berat_gram ?? 250);
        }

        return $beratGram;
    }

    /**
     * Tambahkan kontribusi food_saved (kg) ke akun customer pemilik pesanan.
     */
    public function addCustomerFoodSaved(float $foodSavedKg): void
    {
        if (!$this->user_id || $foodSavedKg <= 0) {
            return;
        }

        $customer = User::lockForUpdate()->find($this->user_id);
        if ($customer) {
            $customer->food_saved = round(((float) ($customer->food_saved ?? 0)) + $foodSavedKg, 2);
            $customer->save();
        }
    }

    /**
     * Kembalikan stok makanan ke daftar_makanans untuk pesanan ini.
     */
    public function restoreFoodStock(): void
    {
        $items = ItemPesanan::where('pesanan_id', $this->id)->get();

        foreach ($items as $item) {
            $makanan = DaftarMakanan::where('id', $item->daftar_makanan_id)
                ->lockForUpdate()
                ->first();

            if ($makanan) {
                $makanan->stok = (int) $makanan->stok + (int) $item->kuantitas;
                if ($makanan->stok > 0) {
                    $makanan->status = true;
                }
                $makanan->save();
            }
        }
    }

    /**
     * Batalkan otomatis pesanan Delivery yang belum diambil kurir melebihi batas waktu.
     */
    public static function expireStaleOrders(): int
    {
        $batasWaktu = now()->subMinutes(self::EXPIRE_MINUTES);
        $jumlah = 0;

        $orderIds = self::where('status', 'new')
            ->where('metode_pengiriman', 'Delivery')
            ->whereNull('courier_user_id')
            ->where('created_at', '<=', $batasWaktu)
            ->pluck('id');

        foreach ($orderIds as $id) {
            $dibatalkan = DB::transaction(function () use ($id, $batasWaktu) {
                $pesanan = self::where('id', $id)
                    ->where('status', 'new')
                    ->where('metode_pengiriman', 'Delivery')
                    ->whereNull('courier_user_id')
                    ->where('created_at', '<=', $batasWaktu)
                    ->lockForUpdate()
                    ->first();

                if (!$pesanan) {
                    return false;
                }

                $pesanan->restoreFoodStock();
                $pesanan->update(['status' => 'canceled']);

                return true;
            }, 3);

            if ($dibatalkan) {
                $jumlah++;
            }
        }

        return $jumlah;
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
