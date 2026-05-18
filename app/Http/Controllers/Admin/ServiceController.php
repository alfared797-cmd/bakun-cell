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
        $service->load(['customer', 'teknisi', 'details', 'warranty']);
        $teknisis = \App\Models\User::where('role', 'teknisi')
            ->withCount(['services as active_tasks_count' => function ($query) {
                $query->whereIn('status', ['penugasan', 'pemeriksaan', 'perbaikan', 'sparepart']);
            }])
            ->get();
        $warranties = \App\Models\Warranty::all();
        $spareparts = \App\Models\Sparepart::all(); // Assuming there is a Sparepart model

        return view('admin.services.show', compact('service', 'teknisis', 'warranties', 'spareparts'));
    }

    public function edit(Service $service)
    {
        // Not used, handled in show
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'status' => 'nullable|string',
            'teknisi_id' => 'nullable|exists:users,id',
            'biaya_jasa' => 'nullable|numeric',
            'warranty_id' => 'nullable|exists:warranties,id',
            'tanggal_selesai' => 'nullable|date',
            'deskripsi_perbaikan' => 'nullable|string',
        ]);

        if (isset($validated['status']) && $validated['status'] == 'selesai') {
            if (!$service->tanggal_selesai) {
                $validated['tanggal_selesai'] = now();
            }
            if ($service->status != 'selesai') {
                $validated['is_selesai_notified'] = false; // Mark as unread for customer
            }
            if ($service->status === 'claim garansi') {
                $validated['warranty_id'] = null;
                
                \App\Models\WarrantyClaim::where('service_id', $service->id)
                    ->whereIn('status', ['pending', 'diproses'])
                    ->update(['status' => 'selesai']);
            }
        }

        // Calculate total_biaya based on details and biaya_jasa
        $biayaJasa = $validated['biaya_jasa'] ?? $service->biaya_jasa ?? 0;
        $totalBiayaDetails = $service->details()->sum('subtotal') ?? 0;
        $validated['total_biaya'] = $biayaJasa + $totalBiayaDetails;

        $service->update($validated);

        return back()->with('success', 'Transaksi servis berhasil diperbarui!');
    }

    public function destroy(Service $service)
    {
        // Implement later
    }
}
