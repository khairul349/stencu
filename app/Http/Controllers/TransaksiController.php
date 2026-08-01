<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\User;
use App\Models\DetailTransaksi;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    /**
     * Display a listing of transactions.
     */
    public function index()
    {
        // Load with cashier user and transaction details
        $transaksi = Transaksi::with(['user', 'details'])->orderBy('id', 'desc')->get();
        return view('transaksi.index', compact('transaksi'));
    }

    /**
     * Display today's transaction history with summaries and filters.
     */
    public function historyPendapatan(Request $request)
    {
        $today = Carbon::today();

        // 1. Calculate today's stats (for summary blocks)
        $totalPendapatanHariIni = Transaksi::whereDate('created_at', $today)->sum('total_bayar');
        $transaksiHariIni = Transaksi::whereDate('created_at', $today)->count();
        $rataRataNilaiTransaksi = $transaksiHariIni > 0 ? $totalPendapatanHariIni / $transaksiHariIni : 0;

        $bestSeller = DetailTransaksi::select('nama_menu', DB::raw('SUM(jumlah) as qty'))
            ->whereDate('created_at', $today)
            ->groupBy('nama_menu')
            ->orderBy('qty', 'desc')
            ->first();
        $menuTerlarisHariIni = $bestSeller ? $bestSeller->nama_menu . ' (' . $bestSeller->qty . ' pcs)' : 'Belum ada transaksi';

        // 2. Query today's transactions with filtering
        $query = Transaksi::whereDate('created_at', $today)->with(['user', 'details.menu'])->orderBy('id', 'desc');

        if ($request->filled('cashier_id')) {
            $query->where('user_id', $request->get('cashier_id'));
        }

        if ($request->filled('payment_method')) {
            $query->where('metode_pembayaran', $request->get('payment_method'));
        }

        if ($request->filled('hour_range')) {
            $range = $request->get('hour_range');
            if ($range === '00-06') {
                $query->whereTime('created_at', '>=', '00:00:00')->whereTime('created_at', '<=', '05:59:59');
            } elseif ($range === '06-12') {
                $query->whereTime('created_at', '>=', '06:00:00')->whereTime('created_at', '<=', '11:59:59');
            } elseif ($range === '12-18') {
                $query->whereTime('created_at', '>=', '12:00:00')->whereTime('created_at', '<=', '17:59:59');
            } elseif ($range === '18-24') {
                $query->whereTime('created_at', '>=', '18:00:00')->whereTime('created_at', '<=', '23:59:59');
            }
        }

        $transaksi = $query->get();

        return view('transaksi.history', compact(
            'transaksi',
            'totalPendapatanHariIni',
            'transaksiHariIni',
            'rataRataNilaiTransaksi',
            'menuTerlarisHariIni'
        ));
    }

    /**
     * Display monthly transaction history with summaries and filters.
     */
    public function historyBulanan(Request $request)
    {
        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);

        // 1. Calculate base monthly statistics
        $totalPendapatanBulanIni = Transaksi::whereMonth('created_at', $month)->whereYear('created_at', $year)->sum('total_bayar');
        $totalTransaksiBulanIni = Transaksi::whereMonth('created_at', $month)->whereYear('created_at', $year)->count();
        $rataRataNilaiTransaksi = $totalTransaksiBulanIni > 0 ? $totalPendapatanBulanIni / $totalTransaksiBulanIni : 0;

        $bestSeller = DetailTransaksi::select('nama_menu', DB::raw('SUM(jumlah) as qty'))
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->groupBy('nama_menu')
            ->orderBy('qty', 'desc')
            ->first();
        $menuTerlarisBulanIni = $bestSeller ? $bestSeller->nama_menu . ' (' . $bestSeller->qty . ' pcs)' : 'Belum ada transaksi';

        $mostCommonPayment = Transaksi::select('metode_pembayaran', DB::raw('COUNT(*) as count'))
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->groupBy('metode_pembayaran')
            ->orderBy('count', 'desc')
            ->first();
        $metodeTerbanyak = $mostCommonPayment ? strtoupper($mostCommonPayment->metode_pembayaran) . ' (' . $mostCommonPayment->count . ')' : 'Belum ada';

        $jumlahPelangganBulanIni = $totalTransaksiBulanIni; // Each transaction represents a served customer instance

        // 2. Query filtered transactions list
        $query = Transaksi::whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->with(['user', 'details'])
            ->orderBy('id', 'desc');

        if ($request->filled('payment_method')) {
            $query->where('metode_pembayaran', $request->get('payment_method'));
        }

        $transaksi = $query->get();

        return view('transaksi.history_bulanan', compact(
            'transaksi',
            'month',
            'year',
            'totalPendapatanBulanIni',
            'totalTransaksiBulanIni',
            'rataRataNilaiTransaksi',
            'menuTerlarisBulanIni',
            'metodeTerbanyak',
            'jumlahPelangganBulanIni'
        ));
    }
}
