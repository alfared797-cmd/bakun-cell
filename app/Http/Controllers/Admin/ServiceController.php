<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Warranty;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('filter', 'all');

        $query = Service::with(['customer', 'teknisi']);

        if ($filter === 'belum_selesai') {
            $query->whereIn('status', ['pending', 'penugasan', 'pemeriksaan', 'perbaikan', 'sparepart', 'claim garansi']);
        } elseif ($filter === 'selesai') {
            $query->whereIn('status', ['selesai', 'pelanggan_menerima']);
        } elseif ($filter === 'tidak_bisa_diperbaiki') {
            $query->where('status', 'tidak_bisa_diperbaiki');
        } elseif ($filter === 'dikembalikan') {
            $query->where('status', 'dikembalikan');
        } elseif ($filter === 'claim_garansi') {
            $query->where('status', 'claim garansi');
        }

        $latestServices = $query->latest()->paginate(10)->withQueryString();

        // Data for top section (Pengajuan Pending)
        $pendingServices = Service::with(['customer'])->where('status', 'pending')->get();

        // Panduan Garansi from DB
        $warranties = Warranty::all();

        return view('admin.services.index', compact(
            'pendingServices', 
            'latestServices',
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
                $query->whereIn('status', ['penugasan', 'pemeriksaan', 'perbaikan', 'sparepart', 'claim garansi', 'menunggu_persetujuan_pelanggan', 'pelanggan_menyetujui']);
            }])
            ->with(['services' => function ($query) {
                $query->whereIn('status', ['penugasan', 'pemeriksaan', 'perbaikan', 'sparepart', 'claim garansi', 'menunggu_persetujuan_pelanggan', 'pelanggan_menyetujui']);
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
            'kategori_kerusakan' => 'nullable|string',
            'keterangan_batal' => 'nullable|string|max:255',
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

        if (isset($validated['status']) && $validated['status'] === 'pelanggan_menyetujui') {
            $validated['persetujuan_biaya'] = 'setuju';
        }

        // Calculate total_biaya based on details, biaya_jasa, and biaya_antar_jemput
        $biayaJasa = $validated['biaya_jasa'] ?? $service->biaya_jasa ?? 0;
        $totalBiayaDetails = $service->details()->sum('subtotal') ?? 0;
        $biayaAntarJemput = floatval($service->biaya_antar_jemput ?? 0);
        $validated['total_biaya'] = $biayaJasa + $totalBiayaDetails + $biayaAntarJemput;

        $service->update($validated);

        return back()->with('success', 'Transaksi servis berhasil diperbarui!');
    }

    public function destroy(Service $service)
    {
        // Implement later
    }

    public function createOffline()
    {
        $teknisis = \App\Models\User::where('role', 'teknisi')
            ->withCount(['services as active_tasks_count' => function ($query) {
                $query->whereIn('status', ['penugasan', 'pemeriksaan', 'perbaikan', 'sparepart', 'claim garansi', 'menunggu_persetujuan_pelanggan', 'pelanggan_menyetujui']);
            }])
            ->get();

        return view('admin.services.create_offline', compact('teknisis'));
    }

    public function storeOffline(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'jenis_perangkat' => 'required|string|max:255',
            'keluhan_utama' => 'required|string',
            'teknisi_id' => 'required|exists:users,id',
        ]);

        $phone = $request->customer_phone;
        $customer = \App\Models\User::where('phone', $phone)->first();

        if (!$customer) {
            $email = $phone . '@gmail.com';
            
            $baseEmail = $email;
            $counter = 1;
            while (\App\Models\User::where('email', $email)->exists()) {
                $email = $phone . '_' . $counter . '@gmail.com';
                $counter++;
            }

            $customer = \App\Models\User::create([
                'name' => $request->customer_name,
                'email' => $email,
                'phone' => $phone,
                'role' => 'customer',
                'password' => \Illuminate\Support\Facades\Hash::make($phone),
            ]);
        }

        $service = \App\Models\Service::create([
            'customer_id' => $customer->id,
            'teknisi_id' => $request->teknisi_id,
            'no_referensi' => 'OFF' . strtoupper(\Illuminate\Support\Str::random(8)),
            'jenis_perangkat' => $request->jenis_perangkat,
            'keluhan_utama' => $request->keluhan_utama,
            'metode_pengiriman' => 'antar_langsung_offline',
            'status' => 'penugasan',
            'biaya_jasa' => 0,
            'total_biaya' => 0,
            'tanggal_mulai' => now(),
        ]);

        // Recalculate queue
        \App\Models\Service::recalculateQueue($request->teknisi_id);

        return redirect()->route('admin.services.index')->with('success', 'Servis offline berhasil ditambahkan!');
    }
}
