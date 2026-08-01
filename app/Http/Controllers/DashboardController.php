<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Menu;
use App\Models\BahanBaku;
use App\Models\Employee;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the boss / assistant dashboard.
     */
    public function index()
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        // Stats queries
        $pendapatanHariIni = Transaksi::whereDate('created_at', $today)->sum('total_bayar');
        $pendapatanBulanIni = Transaksi::whereBetween('created_at', [$startOfMonth, $endOfMonth])->sum('total_bayar');
        $totalTransaksi = Transaksi::count();
        $totalMenu = Menu::whereHas('kategori', function($q) {
            $q->whereIn('nama', ['Coffee', 'Non-Coffee']);
        })->count();
        $totalBahanBaku = BahanBaku::count();
        $totalKaryawan = Employee::where('jabatan', '!=', 'boss')->count();

        // Chart.js Data (daily sales for current month / last 30 days)
        $chartQuery = Transaksi::selectRaw('DATE(created_at) as date, SUM(total_bayar) as total')
            ->where('created_at', '>=', Carbon::now()->subDays(14)->startOfDay())
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        $chartLabels = [];
        $chartValues = [];

        foreach ($chartQuery as $item) {
            $chartLabels[] = Carbon::parse($item->date)->translatedFormat('d M');
            $chartValues[] = (float) $item->total;
        }

        // Fallback if data is empty
        if (empty($chartLabels)) {
            $chartLabels = [Carbon::today()->translatedFormat('d M')];
            $chartValues = [0];
        }

        return view('dashboard.index', compact(
            'pendapatanHariIni',
            'pendapatanBulanIni',
            'totalTransaksi',
            'totalMenu',
            'totalBahanBaku',
            'totalKaryawan',
            'chartLabels',
            'chartValues'
        ));
    }
}
