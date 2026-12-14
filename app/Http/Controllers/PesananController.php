<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    /**
     * Halaman Order FnB Owner:
     * tampilkan pesanan milik resto ini yang statusnya 'new' atau 'assigned' (belum diambil courier dari resto).
     */
    public function order()
    {
        Pesanan::expireStaleOrders();

        $pesanans = Pesanan::with(['customer', 'itemPesanans.daftarMakanan'])
            ->when(auth()->check(), fn ($q) => $q->where('fnb_user_id', auth()->id()))
            ->whereIn('status', ['new', 'assigned'])
            ->orderBy('id', 'asc')
            ->get();

        return view('fnb-owner.order', compact('pesanans'));
    }

    /**
     * Halaman History FnB Owner:
     * tampilkan pesanan milik resto ini yang sudah 'picked up' atau 'completed'.
     */
    public function history()
    {
        $pesanans = Pesanan::with(['customer', 'itemPesanans.daftarMakanan'])
            ->when(auth()->check(), fn ($q) => $q->where('fnb_user_id', auth()->id()))
            ->whereIn('status', ['picked up', 'completed', 'complete'])
            ->orderByDesc('updated_at')
            ->get();

        return view('fnb-owner.history', compact('pesanans'));
    }

    /**
     * AJAX / POST: tombol konfirmasi di halaman Order restoran.
     * - Delivery: status 'assigned' -> 'picked up' (kurir sudah mengambil dari restoran)
     * - Pick-Up : status 'new' -> 'completed' (pelanggan sudah mengambil sendiri, tanpa kurir)
     */
    public function updateStatusDriver(Request $request, $id)
    {
        // Restoran hanya boleh mengubah pesanannya sendiri
        $pesanan = Pesanan::where('id', $id)
            ->where('fnb_user_id', auth()->id())
            ->firstOrFail();

        if ($pesanan->metode_pengiriman === 'Pick Up') {
            $berhasil = DB::transaction(function () use ($pesanan) {
                $lockedPesanan = Pesanan::where('id', $pesanan->id)
                    ->where('fnb_user_id', auth()->id())
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedPesanan->status !== 'new') {
                    return false;
                }

                $beratGram = $lockedPesanan->resolveTotalBeratGram();
                $foodSavedKg = round($beratGram / 1000, 2);

                $lockedPesanan->update([
                    'status'              => 'completed',
                    'total_berat_makanan' => $lockedPesanan->total_berat_makanan ?: $beratGram,
                ]);

                // Tambah milestone food_saved untuk customer pada metode Pick-Up
                $lockedPesanan->addCustomerFoodSaved($foodSavedKg);

                // UC08: beri tahu pelanggan bahwa pesanan sudah diambil
                if ($lockedPesanan->user_id) {
                    Notifikasi::firstOrCreate(
                        ['pesanan_id' => $lockedPesanan->id],
                        [
                            'user_id' => $lockedPesanan->user_id,
                            'pesan' => 'Pesanan #' . $lockedPesanan->id .
                                ' sudah diambil. Terima kasih! Jangan lupa beri penilaian untuk restoran.',
                        ]
                    );
                }

                return true;
            });

            if (!$berhasil) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan Pick-Up ini sudah diproses.',
                ], 422);
            }
        } else {
            if ($pesanan->status !== 'assigned') {
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan belum diambil oleh courier (status harus assigned).',
                ], 422);
            }

            $pesanan->update(['status' => 'picked up']);
        }

        return response()->json([
            'success'    => true,
            'message'    => 'Status pesanan berhasil diperbarui.',
            'pesanan_id' => $pesanan->id,
        ]);
    }
}
