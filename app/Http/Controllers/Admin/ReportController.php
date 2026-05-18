<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Sparepart;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\GeneralExport; // I will create this

class ReportController extends Controller
{
    public function index()
    {
        // Simple counts for the dashboard
        $stats = [
            'total_services' => Service::count(),
            'revenue' => Service::where('status', 'selesai')->sum('total_biaya'),
            'total_parts' => Sparepart::count(),
            'total_customers' => User::where('role', 'customer')->count(),
        ];

        return view('admin.reports.index', compact('stats'));
    }

    public function generate(Request $request)
    {
        $type = $request->type; // 'service', 'sparepart', 'user'
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $status = $request->status;
        $role = $request->role;

        $data = $this->getData($type, $startDate, $endDate, $status, $role);

        return view('admin.reports.index', [
            'type' => $type,
            'results' => $data,
            'filters' => $request->all(),
            'stats' => [
                'total_services' => Service::count(),
                'revenue' => Service::where('status', 'selesai')->sum('total_biaya'),
                'total_parts' => Sparepart::count(),
                'total_customers' => User::where('role', 'customer')->count(),
            ]
        ]);
    }

    public function export(Request $request)
    {
        $type = $request->type;
        $format = $request->format; // 'pdf', 'excel'
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $status = $request->status;
        $role = $request->role;

        $data = $this->getData($type, $startDate, $endDate, $status, $role);
        
        $fileName = 'Laporan_' . ucfirst($type) . '_' . date('Ymd_His');

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('admin.reports.export_pdf', [
                'data' => $data,
                'type' => $type,
                'filters' => $request->all()
            ])->setPaper('a4', 'landscape');
            return $pdf->download($fileName . '.pdf');
        }

        if ($format === 'excel') {
            return Excel::download(new GeneralExport($data, $type), $fileName . '.xlsx');
        }
    }

    private function getData($type, $startDate, $endDate, $status = null, $role = null)
    {
        if ($type === 'service') {
            $query = Service::with(['customer', 'teknisi']);
            if ($startDate) $query->whereDate('created_at', '>=', $startDate);
            if ($endDate) $query->whereDate('created_at', '<=', $endDate);
            if ($status && $status !== 'all') $query->where('status', $status);
            return $query->latest()->get();
        }

        if ($type === 'sparepart') {
            $query = Sparepart::query();
            // Filter categories or stock status could be added
            return $query->latest()->get();
        }

        if ($type === 'user') {
            $query = User::query();
            if ($role && $role !== 'all') $query->where('role', $role);
            if ($startDate) $query->whereDate('created_at', '>=', $startDate);
            if ($endDate) $query->whereDate('created_at', '<=', $endDate);
            return $query->latest()->get();
        }

        if ($type === 'teknisi') {
            $query = User::where('role', 'teknisi')
                ->withCount(['services as total_tasks'])
                ->withCount(['services as completed_tasks' => function($q) {
                    $q->where('status', 'selesai');
                }])
                ->withCount(['services as active_tasks' => function($q) {
                    $q->whereIn('status', ['penugasan', 'pemeriksaan', 'perbaikan', 'sparepart']);
                }]);
            
            return $query->get()->map(function($teknisi) use ($startDate, $endDate) {
                $serviceQuery = Service::where('teknisi_id', $teknisi->id)->where('status', 'selesai');
                if ($startDate) $serviceQuery->whereDate('created_at', '>=', $startDate);
                if ($endDate) $serviceQuery->whereDate('created_at', '<=', $endDate);
                
                $teknisi->revenue_generated = $serviceQuery->sum('biaya_jasa') ?? 0;
                
                if ($startDate || $endDate) {
                    $taskQuery = Service::where('teknisi_id', $teknisi->id);
                    if ($startDate) $taskQuery->whereDate('created_at', '>=', $startDate);
                    if ($endDate) $taskQuery->whereDate('created_at', '<=', $endDate);
                    
                    $teknisi->total_tasks = (clone $taskQuery)->count();
                    $teknisi->completed_tasks = (clone $taskQuery)->where('status', 'selesai')->count();
                    $teknisi->active_tasks = (clone $taskQuery)->whereIn('status', ['penugasan', 'pemeriksaan', 'perbaikan', 'sparepart'])->count();
                }
                
                return $teknisi;
            });
        }

        if ($type === 'garansi') {
            $query = \App\Models\WarrantyClaim::with(['originalService.customer', 'originalService.warranty']);
            if ($startDate) $query->whereDate('created_at', '>=', $startDate);
            if ($endDate) $query->whereDate('created_at', '<=', $endDate);
            if ($status && $status !== 'all') {
                if ($status === 'selesai') {
                    $query->where(function($q) {
                        $q->where('status', 'selesai')
                          ->orWhereHas('originalService', function($sq) {
                              $sq->where('status', 'selesai');
                          });
                    });
                } else {
                    $query->where('status', $status)
                          ->whereHas('originalService', function($sq) {
                              $sq->where('status', '!=', 'selesai');
                          });
                }
            }
            return $query->latest()->get();
        }

        return collect();
    }
}
