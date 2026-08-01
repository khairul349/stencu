<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KategoriMenu;

class KategoriMenuController extends Controller
{
    /**
     * Display a listing of categories.
     */
    public function index()
    {
        $kategori = KategoriMenu::whereIn('nama', ['Coffee', 'Non-Coffee'])->orderBy('id', 'desc')->get();
        return view('kategori.index', compact('kategori'));
    }

    /**
     * Store a newly created category.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|in:Coffee,Non-Coffee|unique:kategori_menus,nama',
        ]);

        KategoriMenu::create([
            'nama' => $request->nama,
        ]);

        return redirect()->route('kategori.index')->with('swal_success', 'Kategori baru berhasil ditambahkan.');
    }

    /**
     * Update the specified category.
     */
    public function update(Request $request, $id)
    {
        $kategori = KategoriMenu::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|in:Coffee,Non-Coffee|unique:kategori_menus,nama,' . $kategori->id,
        ]);

        $kategori->update([
            'nama' => $request->nama,
        ]);

        return redirect()->route('kategori.index')->with('swal_success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Remove the specified category.
     */
    public function destroy($id)
    {
        $kategori = KategoriMenu::findOrFail($id);
        
        // Prevent deletion if it contains menu items
        if ($kategori->menus()->count() > 0) {
            return redirect()->route('kategori.index')->with('swal_error', 'Gagal menghapus! Kategori ini masih digunakan oleh beberapa menu.');
        }

        $kategori->delete();
        return redirect()->route('kategori.index')->with('swal_success', 'Kategori berhasil dihapus.');
    }
}
