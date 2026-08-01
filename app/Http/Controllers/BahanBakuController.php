<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BahanBaku;

class BahanBakuController extends Controller
{
    /**
     * Display a listing of raw materials.
     */
    public function index()
    {
        $bahanBaku = BahanBaku::orderBy('id', 'desc')->get();
        return view('bahan_baku.index', compact('bahanBaku'));
    }

    /**
     * Store a newly created raw material.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'stok' => 'required|numeric|min:0',
            'satuan' => 'required|string|max:50',
        ]);

        BahanBaku::create([
            'nama' => $request->nama,
            'stok' => $request->stok,
            'satuan' => $request->satuan,
        ]);

        return redirect()->route('bahan_baku.index')->with('swal_success', 'Bahan Baku baru berhasil ditambahkan.');
    }

    /**
     * Update the specified raw material.
     */
    public function update(Request $request, $id)
    {
        $bahanBaku = BahanBaku::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'stok' => 'required|numeric|min:0',
            'satuan' => 'required|string|max:50',
        ]);

        $bahanBaku->update([
            'nama' => $request->nama,
            'stok' => $request->stok,
            'satuan' => $request->satuan,
        ]);

        return redirect()->route('bahan_baku.index')->with('swal_success', 'Bahan Baku berhasil diperbarui.');
    }

    /**
     * Remove the specified raw material.
     */
    public function destroy($id)
    {
        $bahanBaku = BahanBaku::findOrFail($id);
        $bahanBaku->delete();

        return redirect()->route('bahan_baku.index')->with('swal_success', 'Bahan Baku berhasil dihapus.');
    }
}
