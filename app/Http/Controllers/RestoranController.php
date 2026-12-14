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
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_resto', 'like', '%' . $search . '%')
                        ->orWhere('alamat_resto', 'like', '%' . $search . '%');
                });
            })
            ->orderByDesc('rating')
            ->get()
            ->map(function ($resto) use ($customer) {
                $computed = $customer ? $customer->distanceKmTo($resto) : null;
                $resto->calculated_distance = $computed ?? (float) ($resto->jarak ?? 1.5);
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

        $query = User::where('role', 'fnb-owner');

        if ($terdekat) {
            // Urutkan dari jarak terdekat; restoran tanpa jarak ditaruh paling akhir
            $query->orderByRaw('jarak IS NULL')->orderBy('jarak');
        } else {
            $query->orderByDesc('rating');
        }

        return view('customer.restaurant-list', [
            'restorans' => $query->get(),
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

        // LOWER() di kolom dan kata kunci: "soto", "SOTO", "Soto" dianggap sama
        $pola = '%' . mb_strtolower($keyword) . '%';

        // Restoran yang nama atau alamatnya cocok
        $restorans = User::where('role', 'fnb-owner')
            ->where(function ($q) use ($pola) {
                $q->whereRaw('LOWER(nama_resto) LIKE ?', [$pola])
                    ->orWhereRaw('LOWER(alamat_resto) LIKE ?', [$pola]);
            })
            ->orderByDesc('rating')
            ->get();

        // Makanan aktif yang namanya cocok
        $makanans = DaftarMakanan::with('penjual')
            ->where('status', true)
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
