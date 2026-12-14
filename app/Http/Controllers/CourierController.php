<?php

namespace App\Http\Controllers;

use App\Models\Kontribusi;
use App\Models\Pesanan;
use App\Models\User;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CourierController extends Controller
{
    // UC06: poin yang didapat kurir (Food Hero) setiap pesanan selesai diantar
    private const POIN_PER_ANTARAN = 10;
    /**
     * Halaman Food Hero: menampilkan pesanan berstatus 'new' yang belum diambil courier manapun.
     */

public function foodHero()
{
    $pesanans = Pesanan::with([
    'fnbOwner',
    'customer',
    'itemPesanans.daftarMakanan'
])
        ->where('status', 'new')
        ->whereNull('courier_user_id')
        ->where('metode_pengiriman', 'Delivery')
        ->where('created_at', '>', now()->subMinutes(15))
        ->orderBy('id', 'asc')
        ->get();

    return view('courier.foodhero', compact('pesanans'));
}

    /**
     * Courier menekan Pick This Order:
     * status berubah menjadi 'assigned' dan courier_user_id diisi ID courier yang login
     * agar tidak bisa diambil courier lain.
     */
    public function pickOrder(Request $request, $id)
    {

$pesanan = DB::transaction(function () use ($id) {
    $pesanan = Pesanan::where('id', $id)
        ->where('status', 'new')
        ->where('metode_pengiriman', 'Delivery')
        ->whereNull('courier_user_id')
        ->where('created_at', '>', now()->subMinutes(15))
        ->lockForUpdate()
        ->firstOrFail();

    $pesanan->update([
        'status' => 'assigned',
        'courier_user_id' => auth()->id(),
    ]);

    return $pesanan;
});


        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success'      => true,
                'message'      => 'Pesanan #' . $pesanan->id . ' berhasil diambil untuk diantar!',
                'redirect_url' => route('courier.activity'),
            ]);
        }

        return redirect()->route('courier.activity')->with('success', 'Pesanan #' . $pesanan->id . ' berhasil diambil untuk diantar!');
    }

    /**
     * Halaman Activity: menampilkan pesanan milik courier ini yang sedang aktif ('assigned' atau 'picked up').
     */
    public function activity()
    {
        $pesanans = Pesanan::with(['fnbOwner', 'customer', 'itemPesanans.daftarMakanan'])
            ->where('courier_user_id', auth()->id())
            ->whereIn('status', ['assigned', 'picked up'])
            ->orderByDesc('updated_at')
            ->get();

        return view('courier.activity', compact('pesanans'));
    }

    /**
     * Courier menekan Delivered: status berubah menjadi 'completed'
     * dan pesanan masuk ke riwayat (History).
     */

public function deliverOrder(Request $request, $id)
{
    $pesanan = DB::transaction(function () use ($id) {
        $pesanan = Pesanan::where('id', $id)
            ->where('courier_user_id', auth()->id())
            ->lockForUpdate()
            ->firstOrFail();

        // Mencegah konfirmasi dan penambahan poin berulang
        if ($pesanan->status !== 'picked up') {
            return $pesanan;
        }

        // UC13: memperbarui status pesanan
        $pesanan->update([
            'status' => 'completed',
        ]);

        // UC06: menambahkan poin kontribusi kurir
        $kontribusi = Kontribusi::firstOrCreate(
            ['user_id' => $pesanan->courier_user_id],
            ['total_point' => 0]
        );

        $kontribusi->increment(
            'total_point',
            self::POIN_PER_ANTARAN
        );

        // UC08: membuat notifikasi untuk pelanggan
        if ($pesanan->user_id !== null) {
            Notifikasi::firstOrCreate(
                ['pesanan_id' => $pesanan->id],
                [
                    'user_id' => $pesanan->user_id,
                    'pesan' => 'Pesanan #' . $pesanan->id .
                        ' sudah sampai. Selamat menikmati makananmu!',
                ]
            );
        }

        $earnedPoints = Pesanan::calculateCourierPoints((float) ($pesanan->jarak ?? 1.0));

        $beratGram = (int) ($pesanan->total_berat_makanan ?? 0);
        if ($beratGram <= 0) {
            $pesanan->loadMissing('itemPesanans.daftarMakanan');
            foreach ($pesanan->itemPesanans as $item) {
                $beratGram += (int) $item->kuantitas * (int) ($item->daftarMakanan->berat_gram ?? 250);
            }
        }
        $foodSavedKg = round($beratGram / 1000, 2);

        DB::transaction(function () use ($pesanan, $earnedPoints, $foodSavedKg, $beratGram) {
            // Poin hanya diberikan sekali: kalau pesanan sudah selesai sebelumnya, tidak ditambah lagi
            $sudahSelesai = in_array($pesanan->status, ['completed', 'complete'], true);

            $pesanan->update([
                'status'              => 'completed',
                'total_berat_makanan' => $pesanan->total_berat_makanan ?: $beratGram,
            ]);

            if (!$sudahSelesai) {
                $courier = User::lockForUpdate()->find($pesanan->courier_user_id);
                if ($courier) {
                    $courier->point = round(((float) ($courier->point ?? 0)) + $earnedPoints, 1);
                    $courier->food_saved = round(((float) ($courier->food_saved ?? 0)) + $foodSavedKg, 2);
                    $courier->save();

                    $kontribusi = Kontribusi::firstOrCreate(
                        ['user_id' => $courier->id],
                        ['total_point' => 0]
                    );
                    $kontribusi->total_point = (int) round($courier->point);
                    $kontribusi->save();
                }

                if ($pesanan->user_id) {
                    $customer = User::lockForUpdate()->find($pesanan->user_id);
                    if ($customer) {
                        $customer->food_saved = round(((float) ($customer->food_saved ?? 0)) + $foodSavedKg, 2);
                        $customer->save();
                    }
                }
            }
        });

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Pesanan #' . $pesanan->id . ' telah sampai! +' . $earnedPoints . ' poin ditambahkan.',
                'status'  => 'completed',
            ]);
        }

        return redirect()->route('courier.activity')->with('success', 'Pesanan #' . $pesanan->id . ' telah sampai! +' . $earnedPoints . ' poin ditambahkan.');
    }

    $pesan = 'Pesanan #' . $pesanan->id .
        ' telah sampai dan selesai diantar!';

    if ($request->expectsJson() || $request->ajax()) {
        return response()->json([
            'success' => true,
            'message' => $pesan,
            'status' => $pesanan->status,
        ]);
    }

    return redirect()->route('courier.activity')
        ->with('success', $pesan);
}


    /**
     * Halaman History kurir: menampilkan pesanan milik courier ini yang sudah 'completed'.
     */
    public function history()
    {
        $pesanans = Pesanan::with(['fnbOwner', 'customer', 'itemPesanans.daftarMakanan'])
            ->where('courier_user_id', auth()->id())
            ->whereIn('status', ['completed', 'complete'])
            ->orderByDesc('updated_at')
            ->get();

        return view('courier.history', compact('pesanans'));
    }
}
