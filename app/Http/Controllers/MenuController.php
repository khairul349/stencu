<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\KategoriMenu;
use Illuminate\Support\Facades\File;

class MenuController extends Controller
{
    /**
     * Display a listing of menus.
     */
    public function index()
    {
        $menu = Menu::whereHas('kategori', function($q) {
            $q->whereIn('nama', ['Coffee', 'Non-Coffee']);
        })->with('kategori')->orderBy('id', 'desc')->get();
        $kategori = KategoriMenu::whereIn('nama', ['Coffee', 'Non-Coffee'])->orderBy('nama', 'asc')->get();
        return view('menu.index', compact('menu', 'kategori'));
    }

    /**
     * Store a newly created menu.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => [
                'required',
                \Illuminate\Validation\Rule::exists('kategori_menus', 'id')->where(function ($query) {
                    $query->whereIn('nama', ['Coffee', 'Non-Coffee']);
                }),
            ],
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:tersedia,habis',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/menu'), $fileName);
            $fotoPath = 'uploads/menu/' . $fileName;
        }

        Menu::create([
            'kategori_id' => $request->kategori_id,
            'nama' => $request->nama,
            'harga' => $request->harga,
            'foto' => $fotoPath,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
        ]);

        return redirect()->route('menu.index')->with('swal_success', 'Menu baru berhasil ditambahkan.');
    }

    /**
     * Update the specified menu.
     */
    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        $request->validate([
            'kategori_id' => [
                'required',
                \Illuminate\Validation\Rule::exists('kategori_menus', 'id')->where(function ($query) {
                    $query->whereIn('nama', ['Coffee', 'Non-Coffee']);
                }),
            ],
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:tersedia,habis',
        ]);

        if ($request->hasFile('foto')) {
            // Delete old photo if exists
            if ($menu->foto && File::exists(public_path($menu->foto))) {
                File::delete(public_path($menu->foto));
            }

            $file = $request->file('foto');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/menu'), $fileName);
            $menu->foto = 'uploads/menu/' . $fileName;
        }

        $menu->update([
            'kategori_id' => $request->kategori_id,
            'nama' => $request->nama,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
        ]);

        return redirect()->route('menu.index')->with('swal_success', 'Menu berhasil diperbarui.');
    }

    /**
     * Remove the specified menu.
     */
    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);

        // Delete photo if exists
        if ($menu->foto && File::exists(public_path($menu->foto))) {
            File::delete(public_path($menu->foto));
        }

        $menu->delete();
        return redirect()->route('menu.index')->with('swal_success', 'Menu berhasil dihapus.');
    }
}
