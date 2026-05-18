<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Warranty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $activeServices = Service::where('customer_id', $user->id)
            ->whereNotIn('status', ['selesai', 'batal'])
            ->latest()
            ->get();
            
        $completedServicesCount = Service::where('customer_id', $user->id)
            ->where('status', 'selesai')
            ->count();

        $activeWarrantiesCount = Service::where('customer_id', $user->id)
            ->where('status', 'selesai')
            ->whereNotNull('warranty_id')
            ->count(); // Filtering exact active warranty might need date logic but count is fine for dash

        return view('customer.dashboard', compact('activeServices', 'completedServicesCount', 'activeWarrantiesCount'));
    }

    public function index()
    {
        $services = Service::where('customer_id', Auth::id())
            ->latest()
            ->paginate(5);
        return view('customer.services.index', compact('services'));
    }

    public function create()
    {
        return view('customer.services.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_perangkat' => 'required|string|max:255',
            'keluhan_utama' => 'required|string',
            'metode_pengiriman' => 'required|in:antar_langsung,pickup',
            'alamat_pickup' => 'required_if:metode_pengiriman,pickup',
            'foto_perangkat' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();
        $data['customer_id'] = Auth::id();
        $data['no_referensi'] = 'REQ' . strtoupper(Str::random(8));
        $data['status'] = 'pending';
        $data['biaya_jasa'] = 0; // Set by admin later
        
        if ($request->hasFile('foto_perangkat')) {
            $path = $request->file('foto_perangkat')->store('services/photos', 'public');
            $data['foto_perangkat'] = $path;
        }

        Service::create($data);

        return redirect()->route('customer.services.index')->with('success', 'Pengajuan perbaikan berhasil dikirim!');
    }

    public function show(Service $service)
    {
        $this->authorizeCustomer($service);
        
        // Mark notification as read if it was completed
        if ($service->status === 'selesai' && !$service->is_selesai_notified) {
            $service->update(['is_selesai_notified' => true]);
        }
        
        return view('customer.services.show', compact('service'));
    }

    public function confirmEstimate(Request $request, Service $service)
    {
        $this->authorizeCustomer($service);
        $request->validate(['decision' => 'required|in:setuju,tolak']);

        $updateData = [
            'persetujuan_biaya' => $request->decision,
        ];

        if ($request->decision === 'tolak') {
            $updateData['status'] = 'batal';
        }

        $service->update($updateData);

        $msg = $request->decision === 'setuju' ? 'Biaya disetujui. Teknisi akan segera melanjutkan perbaikan.' : 'Perbaikan dibatalkan.';
        return back()->with('success', $msg);
    }

    public function rate(Request $request, Service $service)
    {
        $this->authorizeCustomer($service);
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'ulasan' => 'nullable|string',
        ]);

        $service->update([
            'rating' => $request->rating,
            'ulasan' => $request->ulasan,
        ]);

        return back()->with('success', 'Terima kasih atas penilaian Anda!');
    }

    public function history()
    {
        $services = Service::where('customer_id', Auth::id())
            ->whereIn('status', ['selesai', 'batal'])
            ->latest()
            ->paginate(5);
        return view('customer.services.history', compact('services'));
    }

    public function warranty()
    {
        $services = Service::where('customer_id', Auth::id())
            ->where('status', 'selesai')
            ->whereNotNull('warranty_id')
            ->with('warranty')
            ->latest()
            ->paginate(5);
        return view('customer.services.warranty', compact('services'));
    }

    public function warrantyDetail(Service $service)
    {
        $this->authorizeCustomer($service);
        if (!$service->warranty_id) {
            abort(404);
        }
        $service->load('warranty', 'teknisi');
        return view('customer.services.warranty_detail', compact('service'));
    }

    public function submitWarrantyClaim(Request $request, Service $service)
    {
        $this->authorizeCustomer($service);
        
        $request->validate([
            'keluhan' => 'required|string',
            'foto' => 'required|image|max:2048',
        ]);

        $path = $request->file('foto')->store('warranty_claims/photos', 'public');

        // Create the claim
        $claim = \App\Models\WarrantyClaim::create([
            'service_id' => $service->id,
            'keluhan' => $request->keluhan,
            'foto' => $path,
            'status' => 'pending'
        ]);

        // Update the existing service task for the technician to handle the claim
        $service->update([
            'status' => 'claim garansi',
            'keluhan_utama' => $service->keluhan_utama . "\n\n[KLAIM GARANSI]: " . $request->keluhan,
        ]);

        return back()->with('success', 'Klaim garansi berhasil diajukan dan telah diteruskan ke teknisi.');
    }

    private function authorizeCustomer(Service $service)
    {
        if ($service->customer_id !== Auth::id()) {
            abort(403);
        }
    }
}
