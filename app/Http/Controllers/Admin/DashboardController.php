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
        $antreanServis = Service::whereNotIn('status', ['selesai', 'batal'])->whereDate('created_at', Carbon::today())->count();
        $totalPendapatan = Service::where('status', 'selesai')->sum('total_biaya');
        $sparepartMenipisCount = Sparepart::where('stok', '<', 5)->count();
        
        // 2. Latest Transactions
        $latestTransactions = Service::with('customer')->latest()->limit(5)->get();

        // 3. Low Stock Spareparts
        $lowStockSpareparts = Sparepart::where('stok', '<', 10)->limit(3)->get();

        // 4. Monthly Performance (Rolling 12 months)
        $monthlyPerformance = Service::select(
            DB::raw('YEAR(created_at) as year'),
            DB::raw('MONTH(created_at) as month'),
            DB::raw('count(*) as count')
        )
        ->where('created_at', '>=', Carbon::now()->subMonths(11)->startOfMonth())
        ->groupBy('year', 'month')
        ->orderBy('year', 'asc')
        ->orderBy('month', 'asc')
        ->get();

        $labels = [];
        $chartData = [];

        // Generate labels and data for the last 12 months
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $labels[] = $month->format('M');
            
            $count = $monthlyPerformance->where('year', $month->year)
                                        ->where('month', $month->month)
                                        ->first();
            $chartData[] = $count ? $count->count : 0;
        }



        // 5. Service Rating
        $averageRating = Service::whereNotNull('rating')->avg('rating') ?: 0;
        $ratingText = 'Cukup';
        if ($averageRating >= 4.5) {
            $ratingText = 'Sempurna';
        } elseif ($averageRating >= 4.0) {
            $ratingText = 'Sangat Baik';
        } elseif ($averageRating >= 3.0) {
            $ratingText = 'Baik';
        }

        // 6. Latest Reviews
        $latestReviews = Service::whereNotNull('ulasan')
            ->where('ulasan', '!=', '')
            ->with(['customer', 'teknisi'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'antreanServis',
            'totalPendapatan',
            'sparepartMenipisCount',
            'latestTransactions',
            'lowStockSpareparts',
            'chartData',
            'labels',
            'averageRating',
            'ratingText',
            'latestReviews'
        ));
    }
}
