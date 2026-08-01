<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meja;

class MejaController extends Controller
{
    /**
     * Display a listing of tables.
     */
    public function index()
    {
        $meja = Meja::orderBy('nomor_meja', 'asc')->get();
        return view('meja.index', compact('meja'));
    }

    /**
     * Store a newly created table.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nomor_meja' => 'required|string|max:50|unique:mejas,nomor_meja',
            'status' => 'required|in:tersedia,terisi',
        ]);

        Meja::create([
            'nomor_meja' => $request->nomor_meja,
            'status' => $request->status,
        ]);

        return redirect()->route('meja.index')->with('swal_success', 'Meja baru berhasil ditambahkan.');
    }

    /**
     * Update the specified table.
     */
    public function update(Request $request, $id)
    {
        $meja = Meja::findOrFail($id);

        $request->validate([
            'nomor_meja' => 'required|string|max:50|unique:mejas,nomor_meja,' . $meja->id,
            'status' => 'required|in:tersedia,terisi',
        ]);

        $meja->update([
            'nomor_meja' => $request->nomor_meja,
            'status' => $request->status,
        ]);

        return redirect()->route('meja.index')->with('swal_success', 'Meja berhasil diperbarui.');
    }

    /**
     * Remove the specified table.
     */
    public function destroy($id)
    {
        $meja = Meja::findOrFail($id);
        $meja->delete();

        return redirect()->route('meja.index')->with('swal_success', 'Meja berhasil dihapus.');
    }
}
