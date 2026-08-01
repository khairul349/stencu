<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    /**
     * Display report filters and results.
     */
    public function index(Request $request)
    {
        $reportType = $request->get('type', 'harian'); // harian, bulanan
        
        $startDate = Carbon::today()->startOfDay();
        $endDate = Carbon::today()->endOfDay();
        $month = Carbon::now()->format('Y-m');

        if ($reportType === 'harian') {
            if ($request->filled('start_date')) {
                $startDate = Carbon::parse($request->start_date)->startOfDay();
            }
            if ($request->filled('end_date')) {
                $endDate = Carbon::parse($request->end_date)->endOfDay();
            }
        } else {
            if ($request->filled('month')) {
                $month = $request->month;
            }
            $parsedMonth = Carbon::parse($month . '-01');
            $startDate = $parsedMonth->copy()->startOfMonth()->startOfDay();
            $endDate = $parsedMonth->copy()->endOfMonth()->endOfDay();
        }

        // 1. Get transactions list in this period
        $transactions = Transaksi::with('user')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at', 'asc')
            ->get();

        // 2. Calculate summary statistics
        $totalPendapatan = $transactions->sum('total_bayar');
        $totalTransaksi = $transactions->count();

        $soldItems = DetailTransaksi::select('nama_menu', DB::raw('SUM(jumlah) as qty_sold'), DB::raw('SUM(subtotal) as revenue_sold'))
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('nama_menu')
            ->orderBy('qty_sold', 'desc')
            ->get();

        return view('laporan.index', compact(
            'reportType',
            'startDate',
            'endDate',
            'month',
            'transactions',
            'totalPendapatan',
            'totalTransaksi',
            'soldItems'
        ));
    }
}
