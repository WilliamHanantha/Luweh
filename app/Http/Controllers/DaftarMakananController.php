<?php

namespace App\Http\Controllers;

use App\Models\DaftarMakanan;
use Illuminate\Http\Request;

class DaftarMakananController extends Controller
{
    public function index()
    {
        $daftarMakanan = auth()->check()
            ? DaftarMakanan::where('penjual_id', auth()->id())->get()
            : DaftarMakanan::all();

        return view('fnb-owner.yourMenu', [
            'daftarMakanan' => $daftarMakanan
        ]);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_makanan' => 'required|string|max:255',
            'deskripsi'    => 'required|string',
            'berat_gram'   => 'required|integer|min:1',
            'harga'        => 'required|numeric',
            'stok'         => 'nullable|integer',
            'status'       => 'nullable|boolean',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
        ]);

        $validatedData['berat_gram'] = $validatedData['berat_gram'] ?? 250;

        $validatedData['stok'] = $validatedData['stok'] ?? 0;
        $validatedData['status'] = $validatedData['status'] ?? false;
        $validatedData['penjual_id'] = $request->input('penjual_id')
            ?? auth()->id()
            ?? \App\Models\User::where('role', 'fnb-owner')->value('id');

        if ($request->hasFile('image')) {
            $imageFile = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $imageFile->getClientOriginalExtension();
            $imageFile->move(public_path('assets/images'), $imageName);
            $validatedData['image'] = 'assets/images/' . $imageName;
        }

        $makanan = DaftarMakanan::create($validatedData);

        if ($request->wantsJson()) {
            return response()->json($makanan, 201);
        }

        return redirect('/fnb-owner')
            ->with('success', 'Menu "' . $makanan->nama_makanan . '" berhasil ditambahkan!');
    }

    /**
     * Ambil menu milik FnB owner yang sedang login.
     */
    private function findOwnedMenu($id): DaftarMakanan
    {
        return DaftarMakanan::where('id', $id)
            ->when(auth()->check(), fn ($q) => $q->where('penjual_id', auth()->id()))
            ->firstOrFail();
    }

    public function setQuantity($id)
    {
        $makanan = $this->findOwnedMenu($id);

        return view('fnb-owner.setQuantity', compact('makanan'));
    }

    public function confirmQuantity(Request $request, $id)
    {
        $request->validate([
            'stok' => 'required|integer|min:1',
        ]);

        $makanan = $this->findOwnedMenu($id);

        $makanan->stok = (int) $request->stok;
        $makanan->status = true;

        // Record the publication date and time.
        $makanan->posted_at = now();

        $makanan->save();

        return redirect('/fnb-owner')
            ->with(
                'success',
                'Menu "' . $makanan->nama_makanan .
                '" berhasil di-post dengan stok ' .
                $makanan->stok . '!'
            );
    }


    public function create()
    {
        return view('fnb-owner.createMakanan');
    }

    public function edit($id)
    {
        $makanan = $this->findOwnedMenu($id);

        return view('fnb-owner.editMakanan', compact('makanan'));
    }

    public function update(Request $request, $id)
    {
        $makanan = $this->findOwnedMenu($id);

        $validatedData = $request->validate([
            'nama_makanan' => 'required|string|max:255',
            'deskripsi'    => 'required|string',
            'berat_gram'   => 'required|integer|min:1',
            'harga'        => 'required|numeric',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imageFile = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $imageFile->getClientOriginalExtension();
            $imageFile->move(public_path('assets/images'), $imageName);
            $validatedData['image'] = 'assets/images/' . $imageName;
        }

        $makanan->update($validatedData);

        return redirect('/fnb-owner')
            ->with('success', 'Menu "' . $makanan->nama_makanan . '" berhasil diperbarui!');
    }

    public function toggleStatus($id)
    {
        $makanan = $this->findOwnedMenu($id);

        if ($makanan->status) {

            $makanan->status = false;
            $makanan->stok = 0;

            // Clear publication timestamp when deactivated.
            $makanan->posted_at = null;

            $makanan->save();

            return redirect('/fnb-owner')
                ->with(
                    'success',
                    'Menu "' . $makanan->nama_makanan .
                    '" berhasil dinonaktifkan!'
                );
        }

        return redirect('/fnb-owner/' . $id . '/set-quantity');
    }


    public function destroy(Request $request, $id)
    {
        $makanan = $this->findOwnedMenu($id);
        $nama = $makanan->nama_makanan;
        $makanan->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Makanan berhasil dihapus'
            ]);
        }

        return redirect('/fnb-owner')
            ->with('success', 'Menu "' . $nama . '" berhasil dihapus!');
    }
}
