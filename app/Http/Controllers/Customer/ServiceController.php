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
            ->whereNotIn('status', ['selesai', 'batal', 'tidak_bisa_diperbaiki', 'dikembalikan', 'pelanggan_menerima'])
            ->latest()
            ->get();
            
        $completedServicesCount = Service::where('customer_id', $user->id)
            ->whereIn('status', ['selesai', 'pelanggan_menerima'])
            ->count();

        $activeWarrantiesCount = Service::where('customer_id', $user->id)
            ->whereIn('status', ['selesai', 'pelanggan_menerima'])
            ->whereNotNull('warranty_id')
            ->with('warranty')
            ->get()
            ->filter(function ($service) {
                if (!$service->tanggal_selesai || !$service->warranty) {
                    return false;
                }
                $endDate = $service->tanggal_selesai->copy()->addDays((int) $service->warranty->masa_berlaku_hari);
                return !$endDate->isPast();
            })
            ->count();

        $canceledOrFailedCount = Service::where('customer_id', $user->id)
            ->whereIn('status', ['batal', 'tidak_bisa_diperbaiki', 'dikembalikan'])
            ->count();

        return view('customer.dashboard', compact(
            'activeServices', 
            'completedServicesCount', 
            'activeWarrantiesCount',
            'canceledOrFailedCount'
        ));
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
            'pickup_date' => 'required_if:metode_pengiriman,pickup|nullable|date|after_or_equal:today',
            'pickup_time' => 'required_if:metode_pengiriman,pickup|nullable|in:9-12,13-15,16-18',
            'foto_perangkat' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();
        $data['customer_id'] = Auth::id();
        $data['no_referensi'] = 'REQ' . strtoupper(Str::random(8));
        $data['status'] = 'pending';
        $data['biaya_jasa'] = 0; // Set by admin later
        
        if ($request->metode_pengiriman === 'pickup' && $request->pickup_date && $request->pickup_time) {
            $time = '09:00:00';
            if ($request->pickup_time === '13-15') {
                $time = '13:00:00';
            } elseif ($request->pickup_time === '16-18') {
                $time = '16:00:00';
            }
            $data['waktu_pickup'] = $request->pickup_date . ' ' . $time;
        }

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
        $request->validate([
            'decision' => 'required|in:setuju,tolak',
            'pilihan_pembayaran_awal' => 'required_if:decision,setuju|in:dp,lunas',
        ]);

        if ($request->decision === 'tolak') {
            $updateData = [
                'persetujuan_biaya' => 'tolak',
                'status' => 'batal',
            ];
            if ($service->is_indent && $service->status_indent === 'approved') {
                $updateData['status_indent'] = 'rejected';
            }
            $service->update($updateData);
            return back()->with('success', 'Perbaikan dibatalkan.');
        }

        $pilihan = $request->pilihan_pembayaran_awal;
        $totalBiaya = floatval($service->total_biaya);
        $nominalAwal = ($pilihan === 'dp') ? ($totalBiaya * 0.5) : $totalBiaya;

        $updateData = [
            'persetujuan_biaya' => 'setuju',
            'pilihan_pembayaran_awal' => $pilihan,
            'nominal_pembayaran_awal' => $nominalAwal,
            'status_pembayaran_awal' => 'belum_dibayar',
            'status' => 'menunggu_pembayaran_awal',
        ];
        if ($service->is_indent && $service->status_indent === 'approved') {
            $updateData['status_indent'] = 'confirmed';
        }
        $service->update($updateData);

        return back()->with('success', 'Biaya disetujui. Silakan lakukan pembayaran awal untuk melanjutkan.');
    }

    public function uploadProofAwal(Request $request, Service $service)
    {
        $this->authorizeCustomer($service);
        $request->validate([
            'bukti_pembayaran_awal' => 'required|image|max:2048',
        ]);

        if ($request->hasFile('bukti_pembayaran_awal')) {
            $path = $request->file('bukti_pembayaran_awal')->store('proofs_pembayaran_awal', 'public');
            
            $service->update([
                'bukti_pembayaran_awal' => $path,
                'status_pembayaran_awal' => 'menunggu_verifikasi',
                'status' => 'menunggu_verifikasi_awal',
                'catatan_penolakan_awal' => null,
            ]);

            return back()->with('success', 'Bukti pembayaran awal berhasil diunggah. Menunggu verifikasi admin.');
        }

        return back()->with('error', 'Gagal mengunggah bukti pembayaran.');
    }

    public function selectFinalPayment(Request $request, Service $service)
    {
        $this->authorizeCustomer($service);
        $request->validate([
            'metode_pelunasan' => 'required|in:transfer,tunai_toko',
            'bukti_pembayaran_akhir' => 'required_if:metode_pelunasan,transfer|image|max:2048',
        ]);

        $updateData = [
            'metode_pelunasan' => $request->metode_pelunasan,
            'status_sebelum_pelunasan' => in_array($service->status, ['batal', 'tidak_bisa_diperbaiki', 'dikembalikan']) ? $service->status : null,
        ];

        if ($request->metode_pelunasan === 'transfer') {
            if ($request->hasFile('bukti_pembayaran_akhir')) {
                $path = $request->file('bukti_pembayaran_akhir')->store('proofs_pembayaran_akhir', 'public');
                $updateData['bukti_pembayaran_akhir'] = $path;
                $updateData['status_pembayaran_akhir'] = 'menunggu_verifikasi';
                $updateData['status'] = 'pelunasan';
                $updateData['catatan_penolakan_akhir'] = null;
            } else {
                return back()->with('error', 'Bukti pelunasan wajib diunggah untuk metode transfer.');
            }
        } else {
            $updateData['status_pembayaran_akhir'] = 'belum_dibayar';
            $updateData['bukti_pembayaran_akhir'] = null;
            $updateData['status'] = 'pelunasan';
        }

        $service->update($updateData);

        $msg = $request->metode_pelunasan === 'transfer' 
            ? 'Bukti pelunasan berhasil diunggah. Menunggu verifikasi admin.' 
            : 'Pilihan metode pembayaran di toko disimpan. Silakan datang ke toko untuk mengambil unit.';
            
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
            ->whereIn('status', ['selesai', 'batal', 'tidak_bisa_diperbaiki', 'dikembalikan', 'pelanggan_menerima'])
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

    public function receiveUnit(Service $service)
    {
        $this->authorizeCustomer($service);

        if ($service->metode_pengiriman === 'pickup' && $service->status === 'kurir_mengembalikan') {
            $service->update([
                'status' => 'selesai',
            ]);
            return back()->with('success', 'Konfirmasi penerimaan unit berhasil! Terima kasih.');
        }

        return back()->with('error', 'Aksi tidak valid.');
    }

    private function authorizeCustomer(Service $service)
    {
        if ($service->customer_id !== Auth::id()) {
            abort(403);
        }
    }
}
