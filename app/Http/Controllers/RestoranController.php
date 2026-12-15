<?php

namespace App\Http\Controllers;

use App\Models\DaftarMakanan;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Http\Request;

class RestoranController extends Controller
{
    public function index(Request $request)
    {
        // Keluar dari Food List (kembali ke Customer Home): kosongkan keranjang lokal
        session()->forget(['order_cart', 'order_method']);

        $search = trim((string) $request->query('search', ''));

        $customer = auth()->user();

        $restorans = User::where('role', 'fnb-owner')
            ->whereHas('daftarMakanans', fn ($q) => $q->where('status', true)->where('stok', '>', 0))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_resto', 'like', '%' . $search . '%')
                        ->orWhere('alamat_resto', 'like', '%' . $search . '%');
                });
            })
            ->orderByDesc('rating')
            ->get()
            ->map(function ($resto) use ($customer) {
                $resto->calculated_distance = $customer ? $customer->distanceKmTo($resto) : null;
                return $resto;
            });

        return view('customer.customer-home', [
            'restorans' => $restorans,
            'search' => $search,
        ]);
    }

    // UC01 alur b & c: Restaurant List (View All / restoran terdekat)
    public function restaurantList(Request $request)
    {
        $terdekat = $request->query('sort') === 'terdekat';
        $customer = auth()->user();

        $restorans = User::where('role', 'fnb-owner')
            ->whereHas('daftarMakanans', fn ($q) => $q->where('status', true)->where('stok', '>', 0))
            ->orderByDesc('rating')
            ->get()
            ->map(function ($resto) use ($customer) {
                $resto->calculated_distance = $customer ? $customer->distanceKmTo($resto) : null;
                return $resto;
            });

        if ($terdekat) {
            $restorans = $restorans->sortBy(function ($resto) {
                return $resto->calculated_distance ?? PHP_INT_MAX;
            })->values();
        }

        return view('customer.restaurant-list', [
            'restorans' => $restorans,
            'terdekat'  => $terdekat,
        ]);
    }

    // UC01 alur a: cari makanan dan restoran (tidak peka huruf besar/kecil)
    public function searchFood(Request $request)
    {
        $keyword = trim((string) $request->query('q', ''));

        if ($keyword === '') {
            return redirect('/customer-home');
        }

        $customer = auth()->user();

        // LOWER() di kolom dan kata kunci: "soto", "SOTO", "Soto" dianggap sama
        $pola = '%' . mb_strtolower($keyword) . '%';

        // Restoran yang nama atau alamatnya cocok (hanya yang punya makanan aktif)
        $restorans = User::where('role', 'fnb-owner')
            ->whereHas('daftarMakanans', fn ($q) => $q->where('status', true)->where('stok', '>', 0))
            ->where(function ($q) use ($pola) {
                $q->whereRaw('LOWER(nama_resto) LIKE ?', [$pola])
                    ->orWhereRaw('LOWER(alamat_resto) LIKE ?', [$pola]);
            })
            ->orderByDesc('rating')
            ->get()
            ->map(function ($resto) use ($customer) {
                $resto->calculated_distance = $customer ? $customer->distanceKmTo($resto) : null;
                return $resto;
            });

        // Makanan aktif yang stoknya masih tersedia dan namanya cocok
        $makanans = DaftarMakanan::with('penjual')
            ->where('status', true)
            ->where('stok', '>', 0)
            ->whereHas('penjual', fn ($q) => $q->where('role', 'fnb-owner'))
            ->whereRaw('LOWER(nama_makanan) LIKE ?', [$pola])
            ->orderBy('harga')
            ->get();

        return view('customer.search-food', [
            'keyword'   => $keyword,
            'restorans' => $restorans,
            'makanans'  => $makanans,
        ]);
    }
}
