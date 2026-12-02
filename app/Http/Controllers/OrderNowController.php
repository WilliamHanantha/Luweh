<?php

namespace App\Http\Controllers;

use App\Models\DaftarMakanan;
use App\Models\ItemPesanan;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderNowController extends Controller
{
    public function index()
    {
        $cart = session('order_cart', []);
        $cartItems = $cart['items'] ?? [];
        $fnbUserId = $cart['fnb_user_id'] ?? null;

        $grup = collect();
        $subtotal = 0;
        $kembaliUrl = $fnbUserId ? url('/food-list/' . $fnbUserId) : url('/customer-home');

        if (!empty($cartItems)) {
            $makanans = DaftarMakanan::whereIn('id', array_keys($cartItems))->get()->keyBy('id');
            $namaResto = User::where('role', 'fnb-owner')->pluck('nama_resto', 'id');

            $items = collect();
            foreach ($cartItems as $makananId => $qty) {
                $makanan = $makanans->get($makananId);
                if (!$makanan || $qty <= 0) {
                    continue;
                }
                $subtotal += $makanan->harga * $qty;
                $items->push((object) [
                    'id'            => $makanan->id,
                    'daftarMakanan' => $makanan,
                    'kuantitas'     => (int) $qty,
                ]);
            }

            if ($items->isNotEmpty()) {
                $grup = $items
                    ->groupBy(fn ($item) => $item->daftarMakanan->penjual_id ?? $fnbUserId)
                    ->map(fn ($groupItems, $ownerId) => [
                        'nama'  => $namaResto[$ownerId] ?? 'Restaurant',
                        'items' => $groupItems,
                    ]);
            }
        }

        return view('customer.order-now', [
            'grup'       => $grup,
            'subtotal'   => $subtotal,
            'customer'   => auth()->user(),
            'kembaliUrl' => $kembaliUrl,
        ]);
    }

    public function tambah($id)
    {
        $cart = session('order_cart', []);
        $items = $cart['items'] ?? [];

        if (isset($items[$id])) {
            $makanan = DaftarMakanan::find($id);
            $maxStok = $makanan ? (int) $makanan->stok : $items[$id];
            if ($items[$id] < $maxStok) {
                $items[$id]++;
            }
            $cart['items'] = $items;
            session(['order_cart' => $cart]);
        }

        return redirect('/order-now');
    }

    public function kurang($id)
    {
        $cart = session('order_cart', []);
        $items = $cart['items'] ?? [];
        $fnbUserId = $cart['fnb_user_id'] ?? null;

        if (isset($items[$id])) {
            if ($items[$id] > 1) {
                $items[$id]--;
            } else {
                unset($items[$id]);
            }

            if (empty($items)) {
                session()->forget(['order_cart', 'order_method']);
                return redirect($fnbUserId ? '/food-list/' . $fnbUserId : '/customer-home');
            }

            $cart['items'] = $items;
            session(['order_cart' => $cart]);
        }

        return redirect('/order-now');
    }

    public function updateAddress(Request $request)
    {
        $request->validate([
            'alamat' => ['required', 'string', 'max:100'],
        ]);

        auth()->user()->update([
            'alamat' => $request->alamat,
        ]);

        return redirect('/order-now')->with('success', 'Alamat berhasil diperbarui!');
    }

    public function yourOrder(Request $request)
    {
        if ($request->isMethod('post')) {
            $method = $request->input('metode_pengiriman', 'Delivery');
            session(['order_method' => in_array($method, ['Pick Up', 'Delivery'], true) ? $method : 'Delivery']);
        }

        $cart = session('order_cart', []);
        $cartItems = $cart['items'] ?? [];
        $fnbUserId = $cart['fnb_user_id'] ?? null;

        if (empty($cartItems)) {
            return redirect('/customer-home');
        }

        $method = session('order_method', 'Delivery');
        $makanans = DaftarMakanan::whereIn('id', array_keys($cartItems))->get()->keyBy('id');
        $fnbOwner = User::find($fnbUserId);
        $customer = auth()->user();

        $price = 0;
        foreach ($cartItems as $makananId => $qty) {
            $makanan = $makanans->get($makananId);
            if ($makanan && $qty > 0) {
                $price += $makanan->harga * $qty;
            }
        }

        $shipping = $method === 'Delivery' ? 4000 : 0;
        $totalPrice = $price + $shipping;

        return view('customer.your-order', [
            'method'     => $method,
            'fnbOwner'   => $fnbOwner,
            'customer'   => $customer,
            'price'      => $price,
            'shipping'   => $shipping,
            'totalPrice' => $totalPrice,
        ]);
    }

    public function confirmOrder(Request $request)
    {
        $cart = session('order_cart', []);
        $cartItems = $cart['items'] ?? [];
        $fnbUserId = $cart['fnb_user_id'] ?? null;

        if (empty($cartItems)) {
            return redirect('/customer-home');
        }

        $method = session('order_method', 'Delivery');
        $makanans = DaftarMakanan::whereIn('id', array_keys($cartItems))->get()->keyBy('id');
        $fnbOwner = User::find($fnbUserId);
        $customer = auth()->user();

        $price = 0;
        foreach ($cartItems as $makananId => $qty) {
            $makanan = $makanans->get($makananId);
            if ($makanan && $qty > 0) {
                $price += $makanan->harga * $qty;
            }
        }

        $shipping = $method === 'Delivery' ? 4000 : 0;
        $alamatPengiriman = $method === 'Delivery'
            ? ($customer->alamat ?? '-')
            : ($fnbOwner->alamat_resto ?? '-');

        DB::transaction(function () use ($cartItems, $fnbUserId, $customer, $method, $alamatPengiriman, $shipping) {
            $makanans = DaftarMakanan::whereIn('id', array_keys($cartItems))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Simpan pesanan ke database dengan status 'new'
            $pesanan = Pesanan::create([
                'user_id'           => $customer->id,
                'fnb_user_id'       => $fnbUserId,
                'status'            => 'new',
                'metode_pengiriman' => $method,
                'alamat_pengiriman' => $alamatPengiriman,
                'nama_penerima'     => $customer->username ?? $customer->name ?? 'Customer',
                'ongkir'            => $shipping,
                'total_harga'       => 0,
            ]);

            $price = 0;
            foreach ($cartItems as $makananId => $qty) {
                $makanan = $makanans->get($makananId);
                if (!$makanan || $qty <= 0 || $makanan->stok <= 0) {
                    continue;
                }

                $validQty = min((int) $qty, (int) $makanan->stok);

                ItemPesanan::create([
                    'pesanan_id'        => $pesanan->id,
                    'daftar_makanan_id' => $makanan->id,
                    'kuantitas'         => $validQty,
                ]);

                // Kurangi stok makanan sesuai kuantitas pesanan customer
                $sisaStok = max(0, (int) $makanan->stok - $validQty);
                $makanan->stok = $sisaStok;
                if ($sisaStok === 0) {
                    $makanan->status = false;
                }
                $makanan->save();

                $price += $makanan->harga * $validQty;
            }

            $pesanan->update([
                'total_harga' => $price + $shipping,
            ]);
        });

        // Bersihkan cart lokal setelah order dikonfirmasi
        session()->forget(['order_cart', 'order_method']);

        return redirect('/customer-home')->with('success', 'Pesanan berhasil dibuat!');
    }
}
