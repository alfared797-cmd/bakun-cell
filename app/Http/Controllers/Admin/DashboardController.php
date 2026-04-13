<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Sparepart;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Stats row
        $antreanServis = Service::whereIn('status', ['pending', 'proses'])->count();
        $totalPendapatan = Service::where('status', 'selesai')->sum('total_biaya');
        $sparepartMenipisCount = Sparepart::where('stok', '<', 5)->count();
        
        // 2. Latest Transactions
        $latestTransactions = Service::with('customer')->latest()->limit(5)->get();

        // 3. Low Stock Spareparts
        $lowStockSpareparts = Sparepart::where('stok', '<', 10)->limit(3)->get();

        // 4. Monthly Performance (Service count per month for the last 12 months)
        $monthlyPerformance = Service::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('count(*) as count')
        )
        ->where('created_at', '>=', Carbon::now()->subMonths(11)->startOfMonth())
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        // Map months to labels
        $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $chartData = array_fill(0, 12, 0);

        foreach ($monthlyPerformance as $perf) {
            $monthIndex = (int)$perf->month - 1;
            $chartData[$monthIndex] = $perf->count;
        }

        // 5. Growth calculation (comparing today to yesterday for fun)
        $todayServices = Service::whereDate('created_at', Carbon::today())->count();
        $yesterdayServices = Service::whereDate('created_at', Carbon::yesterday())->count();
        $serviceGrowth = $todayServices - $yesterdayServices;

        return view('admin.dashboard', compact(
            'antreanServis',
            'totalPendapatan',
            'sparepartMenipisCount',
            'latestTransactions',
            'lowStockSpareparts',
            'chartData',
            'labels',
            'serviceGrowth'
        ));
    }
}
