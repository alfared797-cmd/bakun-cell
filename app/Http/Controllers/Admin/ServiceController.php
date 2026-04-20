<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Warranty;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        // Data for top section (Pengajuan Pending) and Tab 1 (Verifikasi)
        $pendingServices = Service::with(['customer'])->where('status', 'pending')->get();
        
        // Data for bottom section (Transaksi Terbaru)
        $latestServices = Service::with(['customer', 'teknisi'])->latest()->paginate(5)->withQueryString();

        // For other tabs we assume empty for now as requested by user's empty states
        // In a real scenario, we'd query by more specific internal statuses.
        $estimasiServices = collect();
        $penugasanServices = collect();
        $sparepartServices = collect();
        $penyelesaianServices = collect();

        // Panduan Garansi from DB
        $warranties = Warranty::all();

        return view('admin.services.index', compact(
            'pendingServices', 
            'latestServices',
            'estimasiServices',
            'penugasanServices',
            'sparepartServices',
            'penyelesaianServices',
            'warranties'
        ));
    }

    public function create()
    {
        // Return view or implement later
    }

    public function store(Request $request)
    {
        // Implement later
    }

    public function show(Service $service)
    {
        // Implement later
    }

    public function edit(Service $service)
    {
        // Implement later
    }

    public function update(Request $request, Service $service)
    {
        // Implement later
    }

    public function destroy(Service $service)
    {
        // Implement later
    }
}
