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
        $service->load(['customer', 'teknisi', 'kurir', 'details', 'warranty']);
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
        $kurirs = \App\Models\User::where('role', 'kurir')->get();

        return view('admin.services.show', compact('service', 'teknisis', 'warranties', 'spareparts', 'kurirs'));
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
            'kurir_id' => 'nullable|exists:users,id',
            'biaya_jasa' => 'nullable|numeric',
            'warranty_id' => 'nullable|exists:warranties,id',
            'tanggal_selesai' => 'nullable|date',
            'deskripsi_perbaikan' => 'nullable|string',
            'kategori_kerusakan' => 'nullable|string',
            'keterangan_batal' => 'nullable|string|max:255',
        ]);

        if (isset($validated['kurir_id']) && $validated['kurir_id'] && $service->kurir_id != $validated['kurir_id']) {
            if ($service->status === 'pending') {
                $validated['status'] = 'kurir_mengambil';
            } elseif ($service->status === 'selesai') {
                // Admin menugaskan kurir untuk mengembalikan unit yang sudah selesai
                $validated['status'] = 'kurir_mengembalikan';
            }
        }

        if (isset($validated['teknisi_id']) && $validated['teknisi_id'] && $service->teknisi_id != $validated['teknisi_id']) {
            if ($service->status === 'unit_sampai_toko') {
                $validated['status'] = 'penugasan';
            }
        }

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

    public function verifyPaymentAwal(Request $request, Service $service)
    {
        $request->validate([
            'action' => 'required|in:setuju,tolak',
            'catatan_penolakan_awal' => 'required_if:action,tolak|nullable|string|max:255',
        ]);

        if ($request->action === 'setuju') {
            $service->update([
                'status_pembayaran_awal' => 'lunas',
                'dp_dibayar' => $service->nominal_pembayaran_awal,
                'status' => 'pelanggan_menyetujui',
                'catatan_penolakan_awal' => null,
            ]);
            
            // Recalculate technician queue since status is now 'pelanggan_menyetujui'
            if ($service->teknisi_id) {
                Service::recalculateQueue($service->teknisi_id);
            }

            return back()->with('success', 'Pembayaran awal berhasil diverifikasi dan disetujui.');
        } else {
            $service->update([
                'status_pembayaran_awal' => 'ditolak',
                'catatan_penolakan_awal' => $request->catatan_penolakan_awal,
                'status' => 'menunggu_pembayaran_awal',
            ]);

            return back()->with('success', 'Pembayaran awal ditolak. Notifikasi telah dikirim ke pelanggan.');
        }
    }

    public function verifyPaymentAkhir(Request $request, Service $service)
    {
        $request->validate([
            'action' => 'required|in:setuju,tolak',
            'catatan_penolakan_akhir' => 'required_if:action,tolak|nullable|string|max:255',
        ]);

        if ($request->action === 'setuju') {
            $nextStatus = ($service->metode_pengiriman === 'pickup') ? 'kurir_mengembalikan' : 'selesai';
            
            $service->update([
                'status_pembayaran_akhir' => 'lunas',
                'status' => $nextStatus,
                'catatan_penolakan_akhir' => null,
            ]);

            return back()->with('success', 'Pembayaran pelunasan berhasil diverifikasi. Status unit: ' . $service->status_label);
        } else {
            $nextStatus = $service->status_sebelum_pelunasan ?: 'selesai';
            $service->update([
                'status_pembayaran_akhir' => 'ditolak',
                'catatan_penolakan_akhir' => $request->catatan_penolakan_akhir,
                'status' => $nextStatus,
            ]);

            return back()->with('success', 'Pembayaran pelunasan ditolak. Notifikasi telah dikirim ke pelanggan.');
        }
    }

    public function handoverOffline(Request $request, Service $service)
    {
        $service->update([
            'metode_pelunasan' => 'tunai_toko',
            'status_pembayaran_akhir' => 'lunas',
            'status' => 'selesai',
        ]);

        return back()->with('success', 'Serah terima unit selesai. Transaksi ditutup secara tunai di toko.');
    }
}
