<?php

namespace App\Http\Controllers;

use App\Models\MutasiStok;
use App\Models\BahanBaku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MutasiStokController extends Controller
{
    /**
     * Display a listing of the stock mutations.
     */
    public function index()
    {
        $mutasi = MutasiStok::with('bahanBaku')->orderBy('created_at', 'desc')->paginate(15);
        return view('mutasi_stok.index', compact('mutasi'));
    }

    /**
     * Show the form for creating a new mutation.
     */
    public function create()
    {
        $bahanBaku = BahanBaku::orderBy('nama')->get();
        return view('mutasi_stok.create', compact('bahanBaku'));
    }

    /**
     * Store a newly created mutation and adjust stock levels.
     */
    public function store(Request $request)
    {
        $request->validate([
            'bahan_baku_id' => 'required|exists:bahan_bakus,id',
            'tipe' => 'required|in:masuk,keluar',
            'jumlah' => 'required|numeric|min:0.01',
            'keterangan' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($request) {
            $bahan = BahanBaku::findOrFail($request->bahan_baku_id);
            $jumlah = $request->jumlah;

            if ($request->tipe === 'masuk') {
                $bahan->stok += $jumlah;
            } else {
                // Ensure stock does not go negative
                $newStok = $bahan->stok - $jumlah;
                if ($newStok < 0) {
                    abort(400, 'Stok tidak cukup untuk pengeluaran.');
                }
                $bahan->stok = $newStok;
            }

            $bahan->save();

            MutasiStok::create([
                'bahan_baku_id' => $bahan->id,
                'tipe' => $request->tipe,
                'jumlah' => $jumlah,
                'keterangan' => $request->keterangan,
            ]);

            // Low stock alert
            if ($bahan->stok <= $bahan->stok_minimum) {
                session()->flash('low_stock', $bahan->nama);
            }
        });

        return redirect()->route('mutasi-stok.index')
            ->with('swal_success', 'Mutasi stok berhasil dicatat.');
    }

    /**
     * Show the form for editing an existing mutation.
     */
    public function edit($id)
    {
        $mutation = MutasiStok::findOrFail($id);
        $bahanBaku = BahanBaku::orderBy('nama')->get();
        return view('mutasi_stok.edit', compact('mutation', 'bahanBaku'));
    }

    /**
     * Update an existing mutation and adjust the stock accordingly.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'bahan_baku_id' => 'required|exists:bahan_bakus,id',
            'tipe' => 'required|in:masuk,keluar',
            'jumlah' => 'required|numeric|min:0.01',
            'keterangan' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($request, $id) {
            $mutation = MutasiStok::findOrFail($id);
            $oldJumlah = $mutation->jumlah;
            $oldTipe = $mutation->tipe;
            $bahan = BahanBaku::findOrFail($request->bahan_baku_id);
            $newJumlah = $request->jumlah;
            $newTipe = $request->tipe;

            // Revert old mutation effect
            if ($oldTipe === 'masuk') {
                $bahan->stok -= $oldJumlah;
            } else {
                $bahan->stok += $oldJumlah;
            }

            // Apply new mutation effect
            if ($newTipe === 'masuk') {
                $bahan->stok += $newJumlah;
            } else {
                $newStok = $bahan->stok - $newJumlah;
                if ($newStok < 0) {
                    abort(400, 'Stok tidak cukup untuk pengeluaran setelah perubahan.');
                }
                $bahan->stok = $newStok;
            }

            $bahan->save();

            $mutation->update([
                'bahan_baku_id' => $bahan->id,
                'tipe' => $newTipe,
                'jumlah' => $newJumlah,
                'keterangan' => $request->keterangan,
            ]);

            if ($bahan->stok <= $bahan->stok_minimum) {
                session()->flash('low_stock', $bahan->nama);
            }
        });

        return redirect()->route('mutasi-stok.index')
            ->with('swal_success', 'Mutasi stok berhasil diperbarui.');
    }

    /**
     * Remove the specified mutation and revert its stock impact.
     */
    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $mutation = MutasiStok::findOrFail($id);
            $bahan = BahanBaku::findOrFail($mutation->bahan_baku_id);

            // Revert the mutation effect
            if ($mutation->tipe === 'masuk') {
                $bahan->stok -= $mutation->jumlah;
            } else {
                $bahan->stok += $mutation->jumlah;
            }
            $bahan->save();

            $mutation->delete();
        });

        return redirect()->route('mutasi-stok.index')
            ->with('swal_success', 'Mutasi stok berhasil dihapus.');
    }
}
