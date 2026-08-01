<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\KategoriMenu;
use App\Models\Meja;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    /**
     * Display the POS dashboard/register.
     */
    public function index()
    {
        $menus = Menu::whereHas('kategori', function($q) {
            $q->whereIn('nama', ['Coffee', 'Non-Coffee']);
        })->with('kategori')->where('status', 'tersedia')->get();
        
        $categories = KategoriMenu::whereIn('nama', ['Coffee', 'Non-Coffee'])->orderBy('nama', 'asc')->get();
        $mejas = Meja::orderBy('nomor_meja', 'asc')->get();
        
        $pendingTransaksis = Transaksi::with('details.menu')->where('status', 'pending')->get();

        // Calculate Today's Stats
        $today = \Carbon\Carbon::today();
        $pendapatanHariIni = Transaksi::where('status', 'lunas')->whereDate('created_at', $today)->sum('total_bayar');
        $transaksiHariIni = Transaksi::where('status', 'lunas')->whereDate('created_at', $today)->count();

        return view('pos.index', compact('menus', 'categories', 'mejas', 'pendapatanHariIni', 'transaksiHariIni', 'pendingTransaksis'));
    }

    /**
     * Store a newly created transaction.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nomor_meja' => 'required|string',
            'nama_pelanggan' => 'nullable|string|max:255',
            'metode_pembayaran' => 'required|in:tunai,transfer',
            'status' => 'nullable|in:pending,lunas',
            'items' => 'required|array|min:1',
            'items.*.id' => [
                'required',
                function ($attribute, $value, $fail) {
                    $menu = Menu::find($value);
                    if (!$menu) {
                        $fail('Menu dengan ID ' . $value . ' tidak ditemukan.');
                    } else {
                        $menu->load('kategori');
                        if (!$menu->kategori || !in_array($menu->kategori->nama, ['Coffee', 'Non-Coffee'])) {
                            $fail('Menu ' . $menu->nama . ' tidak valid (kategori tidak sesuai).');
                        }
                    }
                }
            ],
            'items.*.qty' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            $status = $request->input('status', 'lunas');
            
            // Check if there is an existing pending transaction for this table
            $existingTransaksi = Transaksi::where('nomor_meja', $request->nomor_meja)
                                          ->where('status', 'pending')
                                          ->first();

            if ($existingTransaksi) {
                // Append items to existing pending transaction
                $transaksi = $existingTransaksi;
                $totalBayar = $transaksi->total_bayar;
                
                foreach ($request->items as $item) {
                    $menu = Menu::findOrFail($item['id']);
                    
                    if ($menu->status !== 'tersedia') {
                        throw new \Exception("Menu '{$menu->nama}' saat ini sedang habis.");
                    }

                    $subtotal = $menu->harga * $item['qty'];
                    $totalBayar += $subtotal;

                    // Add new detail row
                    DetailTransaksi::create([
                        'transaksi_id' => $transaksi->id,
                        'menu_id' => $menu->id,
                        'nama_menu' => $menu->nama,
                        'harga_satuan' => $menu->harga,
                        'jumlah' => $item['qty'],
                        'subtotal' => $subtotal,
                    ]);
                }

                $transaksi->update([
                    'total_bayar' => $totalBayar
                ]);
            } else {
                // Create new transaction
                $totalBayar = 0;
                $detailRecords = [];

                foreach ($request->items as $item) {
                    $menu = Menu::findOrFail($item['id']);
                    
                    if ($menu->status !== 'tersedia') {
                        throw new \Exception("Menu '{$menu->nama}' saat ini sedang habis.");
                    }

                    $subtotal = $menu->harga * $item['qty'];
                    $totalBayar += $subtotal;

                    $detailRecords[] = [
                        'menu_id' => $menu->id,
                        'nama_menu' => $menu->nama,
                        'harga_satuan' => $menu->harga,
                        'jumlah' => $item['qty'],
                        'subtotal' => $subtotal,
                    ];
                }

                $transaksi = Transaksi::create([
                    'user_id' => Auth::id(),
                    'nomor_meja' => $request->nomor_meja,
                    'nama_pelanggan' => $request->nama_pelanggan ?? 'Anonim',
                    'metode_pembayaran' => $request->metode_pembayaran,
                    'total_bayar' => $totalBayar,
                    'status' => $status
                ]);

                foreach ($detailRecords as $detail) {
                    $detail['transaksi_id'] = $transaksi->id;
                    DetailTransaksi::create($detail);
                }
            }

            // Update selected table status to "terisi"
            $meja = Meja::where('nomor_meja', $request->nomor_meja)->first();
            if ($meja) {
                $meja->update(['status' => 'terisi']);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $existingTransaksi ? 'Pesanan berhasil ditambahkan!' : 'Transaksi berhasil disimpan!',
                'transaksi_id' => $transaksi->id,
                'receipt' => [
                    'invoice' => '#' . str_pad($transaksi->id, 5, '0', STR_PAD_LEFT),
                    'kasir' => Auth::user()->name,
                    'meja' => $transaksi->nomor_meja,
                    'pelanggan' => $transaksi->nama_pelanggan,
                    'metode' => $status === 'pending' ? 'BAYAR BELAKANG' : strtoupper($transaksi->metode_pembayaran),
                    'total' => 'Rp ' . number_format($totalBayar, 0, ',', '.'),
                    'tanggal' => $transaksi->created_at->translatedFormat('d M Y H:i'),
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error($e->getMessage());

            $errorMessage = 'Gagal memproses transaksi: ' . $e->getMessage();
            return response()->json([
                'success' => false,
                'message' => $errorMessage
            ], 500);
        }
    }

    /**
     * Finalize pending transaction payment.
     */
    public function finalizePayment($id, Request $request)
    {
        $request->validate([
            'metode_pembayaran' => 'required|in:tunai,transfer',
        ]);

        try {
            DB::beginTransaction();

            $transaksi = Transaksi::findOrFail($id);
            $transaksi->update([
                'status' => 'lunas',
                'metode_pembayaran' => $request->metode_pembayaran,
            ]);

            // Update table status to kosong
            $meja = Meja::where('nomor_meja', $transaksi->nomor_meja)->first();
            if ($meja) {
                $meja->update(['status' => 'kosong']);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran berhasil dilunasi!',
                'receipt' => [
                    'invoice' => '#' . str_pad($transaksi->id, 5, '0', STR_PAD_LEFT),
                    'kasir' => Auth::user()->name,
                    'meja' => $transaksi->nomor_meja,
                    'pelanggan' => $transaksi->nama_pelanggan,
                    'metode' => strtoupper($transaksi->metode_pembayaran),
                    'total' => 'Rp ' . number_format($transaksi->total_bayar, 0, ',', '.'),
                    'tanggal' => $transaksi->updated_at->translatedFormat('d M Y H:i'),
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyelesaikan pembayaran: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display a listing of transactions for cashier.
     */
    public function transaksiList(Request $request)
    {
        $filter = $request->get('filter', 'hari_ini');
        $query = Transaksi::with(['user', 'details'])->orderBy('id', 'desc');

        $today = \Carbon\Carbon::today();

        if ($filter === 'hari_ini') {
            $query->whereDate('created_at', $today);
        } elseif ($filter === 'minggu_ini') {
            $query->whereBetween('created_at', [\Carbon\Carbon::now()->startOfWeek(), \Carbon\Carbon::now()->endOfWeek()]);
        } elseif ($filter === 'bulan_ini') {
            $query->whereMonth('created_at', \Carbon\Carbon::now()->month)
                  ->whereYear('created_at', \Carbon\Carbon::now()->year);
        }

        $transaksi = $query->get();

        return view('pos.transaksi', compact('transaksi', 'filter'));
    }

    /**
     * Print receipt layout for a transaction.
     */
    public function printReceipt($id)
    {
        $transaksi = Transaksi::with(['user', 'details'])->findOrFail($id);
        return view('pos.print', compact('transaksi'));
    }
}
