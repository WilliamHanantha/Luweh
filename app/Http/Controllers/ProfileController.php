<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $alamatDetail = match ($user->role) {
            'fnb-owner'           => $user->alamat_resto,
            'courrier', 'courier' => $user->loc_detail,
            default               => $user->alamat,
        };

        $homeUrl = match ($user->role) {
            'fnb-owner'           => url('/fnb-owner'),
            'courrier', 'courier' => url('/courier'),
            default               => url('/customer-home'),
        };

        return view('profile', [
            'user'         => $user,
            'alamatDetail' => $alamatDetail,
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
        $maxLen = in_array($user->role, ['courrier', 'courier'], true) ? 50 : 100;

        $validated = $request->validate([
            'detail_lokasi' => ['required', 'string', 'max:' . $maxLen],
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
        } elseif (in_array($user->role, ['courrier', 'courier'], true)) {
            $data['loc_detail'] = $validated['detail_lokasi'];
        } else {
            $data['alamat'] = $validated['detail_lokasi'];
        }

        $user->update($data);

        return back()->with('success', 'Alamat dan lokasi map berhasil diperbarui!');
    }
}
