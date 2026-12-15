<?php

namespace App\Http\Controllers;

use App\Models\DaftarMakanan;
use App\Models\User;
use Illuminate\Http\Request;

class FoodListController extends Controller
{
    // UC01: tampilkan makanan yang dijual fnb-owner (restoran) yang dipilih
    public function index(User $restoran)
    {
        abort_if($restoran->role !== 'fnb-owner', 404);

        $makanans = $restoran->daftarMakanans()
            ->where('status', true)
            ->where('stok', '>', 0)
            ->get();

        // Ambil kuantitas sementara dari session lokal jika ada untuk resto ini
        $cart = session('order_cart', []);
        $keranjangQty = [];
        if (($cart['fnb_user_id'] ?? null) == $restoran->id) {
            $keranjangQty = $cart['items'] ?? [];
        }

        $customer = auth()->user();
        $restoran->calculated_distance = $customer ? $customer->distanceKmTo($restoran) : null;

        return view('customer.food-list', [
            'restoran'     => $restoran,
            'makanans'     => $makanans,
            'keranjangQty' => $keranjangQty,
        ]);
    }

    // UC02: tombol Beli — simpan pilihan menu sementara di session lokal (belum ke database)
    public function beli(Request $request)
    {
        if ($request->isMethod('post')) {
            $items = collect($request->input('items', []))
                ->map(fn ($qty) => (int) $qty)
                ->filter(fn ($qty) => $qty > 0);

            if ($items->isEmpty()) {
                return back()->with('pesan', 'Tambahkan makanan terlebih dahulu.');
            }

            $restoranId = (int) $request->input('restoran_id');
            $makanans = DaftarMakanan::whereIn('id', $items->keys())->get()->keyBy('id');

            if ($makanans->isEmpty()) {
                return back()->with('pesan', 'Tambahkan makanan terlebih dahulu.');
            }

            $fnbUserId = $restoranId ?: (int) $makanans->first()->penjual_id;
            $validItems = [];

            foreach ($items as $makananId => $qty) {
                $makanan = $makanans->get($makananId);
                if (!$makanan || !$makanan->status || (int) $makanan->stok <= 0) {
                    continue;
                }
                $validItems[$makanan->id] = min($qty, (int) $makanan->stok);
            }

            if (empty($validItems)) {
                return back()->with('pesan', 'Tambahkan makanan terlebih dahulu.');
            }

            // Simpan hanya di session lokal, belum membuat row di pesanans
            session([
                'order_cart' => [
                    'fnb_user_id' => $fnbUserId,
                    'items'       => $validItems,
                ],
            ]);

            return redirect('/order-now');
        }

        $cart = session('order_cart', []);
        if (!empty($cart['items'])) {
            return redirect('/order-now');
        }

        return back()->with('pesan', 'Tambahkan makanan terlebih dahulu.');
    }
}
