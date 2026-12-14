<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $isCourier = in_array($user->role, ['courrier', 'courier'], true);
        $isFnbOwner = $user->role === 'fnb-owner';

        $alamatDetail = match ($user->role) {
            'fnb-owner'           => $user->alamat_resto,
            'courrier', 'courier' => null,
            default               => $user->alamat,
        };

        $homeUrl = match ($user->role) {
            'fnb-owner'           => url('/fnb-owner'),
            'courrier', 'courier' => url('/courier'),
            default               => url('/customer-home'),
        };

        $totalUlasan = $isFnbOwner
            ? Pesanan::where('fnb_user_id', $user->id)
                ->whereNotNull('rating_ulasan')
                ->count()
            : 0;

        return view('profile', [
            'user'         => $user,
            'isCourier'    => $isCourier,
            'isFnbOwner'   => $isFnbOwner,
            'alamatDetail' => $alamatDetail,
            'totalUlasan'  => $totalUlasan,
            'homeUrl'      => $homeUrl,
        ]);
    }

    public function updateName(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'username' => ['required', 'string', 'max:50', 'unique:users,username,' . $user->id],
        ]);

        $user->update([
            'username' => $validated['username'],
            'name'     => $validated['username'],
        ]);

        return back()->with('success', 'Nama profil berhasil diperbarui!');
    }

    public function updateAddress(Request $request)
    {
        $user = auth()->user();

        if (in_array($user->role, ['courrier', 'courier'], true)) {
            abort(403, 'Kurir tidak memiliki pengaturan alamat.');
        }

        $validated = $request->validate([
            'detail_lokasi' => ['required', 'string', 'max:100'],
            'latitude'      => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'     => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $data = [];
        if (array_key_exists('latitude', $validated) && $validated['latitude'] !== null) {
            $data['latitude'] = $validated['latitude'];
        }
        if (array_key_exists('longitude', $validated) && $validated['longitude'] !== null) {
            $data['longitude'] = $validated['longitude'];
        }

        if ($user->role === 'fnb-owner') {
            $data['alamat_resto'] = $validated['detail_lokasi'];
        } else {
            $data['alamat'] = $validated['detail_lokasi'];
        }

        $user->update($data);

        return back()->with('success', 'Alamat dan lokasi map berhasil diperbarui!');
    }
}
