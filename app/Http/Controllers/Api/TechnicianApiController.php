<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceDetail;
use App\Models\ServiceFee;
use App\Models\Sparepart;
use App\Models\User;
use App\Models\Warranty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class TechnicianApiController extends Controller
{
    /**
     * Login Teknisi
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'device_name' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Email atau password salah.'], 401);
        }

        if (!in_array($user->role, ['teknisi', 'kurir'])) {
            return response()->json(['message' => 'Akses ditolak. Anda bukan teknisi atau kurir.'], 403);
        }

        $token = $user->createToken($request->device_name)->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role
            ]
        ]);
    }

    /**
     * Daftar Tugas Teknisi / Kurir
     */
    public function tasks(Request $request)
    {
        // Auto-process expired indents
        \App\Models\Service::processExpiredIndents();

        $user = $request->user();
        if ($user->role === 'kurir') {
            $tasks = Service::where('kurir_id', $user->id)
                ->whereIn('status', ['kurir_mengambil', 'kurir_membawa', 'kurir_mengembalikan'])
                ->with(['customer', 'details.sparepart', 'serviceFee', 'warranty', 'kurir'])
                ->latest()
                ->get();
        } else {
            $tasks = Service::where('teknisi_id', $user->id)
                ->whereIn('status', ['pending', 'penugasan', 'pemeriksaan', 'perbaikan', 'sparepart', 'claim garansi', 'menunggu_persetujuan_pelanggan', 'pelanggan_menyetujui'])
                ->with(['customer', 'details.sparepart', 'serviceFee', 'warranty', 'kurir'])
                ->latest()
                ->get();
        }

        return response()->json($tasks);
    }

    /**
     * Detail Tugas
     */
    public function taskDetail(Service $service)
    {
        // Auto-process expired indents
        \App\Models\Service::processExpiredIndents();

        $user = auth()->user();
        if ($user->role === 'kurir') {
            if ($service->kurir_id !== $user->id) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }
        } else {
            // Ensure this task belongs to the technician
            if ($service->teknisi_id !== $user->id) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }

            // Automatic status update to 'pemeriksaan' if it's currently 'penugasan'
            if ($service->status === 'penugasan') {
                $service->update(['status' => 'pemeriksaan']);
            }
        }

        return response()->json($service->load(['customer', 'details.sparepart', 'serviceFees', 'warranty', 'kurir'])); 
    }

    /**
     * Get Data Sources
     */
    public function dataSources()
    {
        return response()->json([
            'spareparts' => Sparepart::all(),
            'service_fees' => ServiceFee::all(),
            'warranties' => Warranty::all(),
        ]);
    }

    /**
     * Update Status & Catatan
     */
    public function updateStatus(Request $request, Service $service)
    {
        $user = auth()->user();
        if ($user->role === 'kurir') {
            if ($service->kurir_id !== $user->id) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }

            $request->validate([
                'status' => 'required|in:kurir_membawa,unit_sampai_toko,kurir_mengembalikan,pelanggan_menerima',
            ]);

            $statusToSave = $request->status;
            if ($statusToSave === 'pelanggan_menerima') {
                $statusToSave = 'selesai';
            }

            $service->update([
                'status' => $statusToSave,
            ]);

            return response()->json([
                'message' => 'Status berhasil diperbarui',
                'service' => $service->load(['customer', 'details.sparepart', 'serviceFees', 'warranty', 'kurir'])
            ]);
        }

        if ($service->teknisi_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'status' => 'required|in:penugasan,pemeriksaan,perbaikan,sparepart,selesai,batal,claim garansi,tidak_bisa_diperbaiki,dikembalikan,menunggu_persetujuan_pelanggan,pelanggan_menyetujui',
            'deskripsi_perbaikan' => 'nullable|string',
            'service_fee_ids' => 'nullable|array',
            'service_fee_ids.*' => 'exists:service_fees,id',
            'warranty_id' => 'nullable|exists:warranties,id',
            'kategori_kerusakan' => 'nullable|string',
            'keterangan_batal' => 'nullable|string',
            'is_one_stop' => 'nullable|boolean',
            'spareparts' => 'nullable|array',
            'spareparts.*.id' => 'required_with:spareparts|exists:spareparts,id',
            'spareparts.*.qty' => 'required_with:spareparts|integer|min:1',
            'estimasi_waktu' => 'nullable|integer',
            'is_indent' => 'nullable|boolean',
            'nama_sparepart_indent' => 'nullable|string',
        ]);

        $biayaJasa = 0;
        $estimasiWaktu = $request->input('estimasi_waktu') !== null ? intval($request->input('estimasi_waktu')) : 0;

        if ($request->has('service_fee_ids')) {
            $service->serviceFees()->sync($request->service_fee_ids);
            $fees = ServiceFee::whereIn('id', $request->service_fee_ids)->get();
            $biayaJasa = $fees->sum('harga');
            if ($estimasiWaktu === 0) {
                $estimasiWaktu = $fees->sum('estimasi_waktu');
            }
        } else {
            $biayaJasa = $service->serviceFees()->sum('harga');
            if ($estimasiWaktu === 0) {
                $estimasiWaktu = $service->serviceFees()->sum('estimasi_waktu');
            }
        }
        
        $kategoriKerusakan = $request->kategori_kerusakan ?? $service->kategori_kerusakan;
        if ($kategoriKerusakan) {
            $kategori = strtolower(trim($kategoriKerusakan));
            if (str_contains($kategori, 'ringan')) {
                $biayaJasa = 30000;
            } elseif (str_contains($kategori, 'sedang')) {
                $biayaJasa = 40000;
            } elseif (str_contains($kategori, 'berat')) {
                $biayaJasa = 50000;
            } elseif (str_contains($kategori, 'garansi')) {
                $biayaJasa = 50000;
            }
        }

        if ($biayaJasa === 0) {
            $biayaJasa = floatval($service->biaya_jasa ?? 0);
        }
        if ($estimasiWaktu === 0) {
            $estimasiWaktu = intval($service->estimasi_waktu ?? 0);
        }

        $isIndent = $request->has('is_indent') ? (bool) $request->is_indent : $service->is_indent;
        $namaSparepartIndent = $request->nama_sparepart_indent ?? $service->nama_sparepart_indent;
        $statusIndent = $service->status_indent;
        $estimasiHariIndent = $service->estimasi_hari_indent;
        $hargaSparepartIndent = $service->harga_sparepart_indent;

        if ($isIndent && $service->status_indent === 'none') {
            $statusIndent = 'requested';
        } elseif (!$isIndent) {
            $statusIndent = 'none';
            $namaSparepartIndent = null;
            $estimasiHariIndent = null;
            $hargaSparepartIndent = null;
        }

        $totalBiaya = $biayaJasa + floatval($service->biaya_antar_jemput ?? 0);
        if ($isIndent && $hargaSparepartIndent) {
            $totalBiaya += floatval($hargaSparepartIndent);
        }

        // Process spareparts
        if ($request->has('spareparts')) {
            // Restore stock for existing details before deleting them
            $existingDetails = ServiceDetail::where('service_id', $service->id)->get();
            foreach ($existingDetails as $detail) {
                $sp = Sparepart::find($detail->sparepart_id);
                if ($sp) {
                    $sp->increment('stok', $detail->jumlah);
                }
            }

            // Clear existing
            ServiceDetail::where('service_id', $service->id)->forceDelete();
            
            foreach ($request->spareparts as $spData) {
                $sparepart = Sparepart::find($spData['id']);
                if ($sparepart) {
                    // Cek ketersediaan stok
                    if ($sparepart->stok < $spData['qty']) {
                        return response()->json([
                            'message' => 'Stok sparepart ' . $sparepart->nama_sparepart . ' tidak mencukupi. Sisa stok: ' . $sparepart->stok
                        ], 422);
                    }

                    $subtotal = $sparepart->harga_jual * $spData['qty'];
                    ServiceDetail::create([
                        'service_id' => $service->id,
                        'sparepart_id' => $sparepart->id,
                        'jumlah' => $spData['qty'],
                        'harga_satuan' => $sparepart->harga_jual,
                        'subtotal' => $subtotal,
                    ]);
                    
                    // Deduct the stock
                    $sparepart->decrement('stok', $spData['qty']);
                    
                    $totalBiaya += $subtotal;
                }
            }
        } else {
            // If no spareparts array provided (maybe not updated), calculate from existing details
            $totalBiaya += ServiceDetail::where('service_id', $service->id)->sum('subtotal');
        }

        $newWarrantyId = $request->warranty_id ?? $service->warranty_id;
        if ($service->status === 'claim garansi' && $request->status === 'selesai') {
            $newWarrantyId = null;
            
            \App\Models\WarrantyClaim::where('service_id', $service->id)
                ->whereIn('status', ['pending', 'diproses'])
                ->update(['status' => 'selesai']);
        }
        $statusToSave = $request->status;
        $newPersetujuanBiaya = $service->persetujuan_biaya;

        if ($service->status === 'pemeriksaan' && $service->metode_pengiriman === 'antar_langsung_offline' && $estimasiWaktu > 0) {
            $statusToSave = 'menunggu_persetujuan_pelanggan';
            $newPersetujuanBiaya = 'pending';
        }

        if ($statusToSave === 'pelanggan_menyetujui') {
            $newPersetujuanBiaya = 'setuju';
        }

        $service->update([
            'status' => $statusToSave,
            'deskripsi_perbaikan' => $request->deskripsi_perbaikan,
            'warranty_id' => $newWarrantyId,
            'persetujuan_biaya' => $newPersetujuanBiaya,
            'kategori_kerusakan' => $request->has('kategori_kerusakan') ? $request->kategori_kerusakan : $service->kategori_kerusakan,
            'keterangan_batal' => $request->has('keterangan_batal') ? $request->keterangan_batal : $service->keterangan_batal,
            'is_one_stop' => $request->has('is_one_stop') ? $request->is_one_stop : $service->is_one_stop,
            'is_indent' => $isIndent,
            'nama_sparepart_indent' => $namaSparepartIndent,
            'estimasi_hari_indent' => $estimasiHariIndent,
            'harga_sparepart_indent' => $hargaSparepartIndent,
            'status_indent' => $statusIndent,
            'biaya_jasa' => $biayaJasa,
            'total_biaya' => $totalBiaya,
            'estimasi_waktu' => $estimasiWaktu,
            'tanggal_selesai' => $statusToSave === 'selesai' ? now() : $service->tanggal_selesai,
            'is_selesai_notified' => ($statusToSave === 'selesai' && $service->status !== 'selesai') ? false : $service->is_selesai_notified,
        ]);

        return response()->json([
            'message' => 'Status berhasil diperbarui',
            'service' => $service->load(['customer', 'details.sparepart', 'serviceFees', 'warranty'])
        ]);
    }

    /**
     * Upload Foto Bukti (Before/After)
     */
    public function uploadPhotos(Request $request, Service $service)
    {
        if ($service->teknisi_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'photo_type' => 'required|in:before,after',
            'photo' => 'required|image|max:5120', // 5MB max
        ]);

        $path = $request->file('photo')->store('services/tech_proofs', 'public');
        
        // Assuming we add specific columns or use a separate table.
        // For simplicity, let's assume we use 'foto_perangkat' or add columns.
        // Let's assume we use metadata or just update existing fields if applicable.
        // To follow requirement g: 'mengunggah foto bukti perbaikan sebelum dan sesudah'
        // I should probably have specific columns in services table for before/after.
        
        if ($request->photo_type === 'before') {
            $service->update(['foto_sebelum' => $path]); // Need to add migration for this
        } else {
            $service->update(['foto_sesudah' => $path]); // Need to add migration for this
        }

        return response()->json([
            'message' => 'Foto berhasil diunggah',
            'path' => Storage::url($path)
        ]);
    }

    /**
     * Riwayat Pekerjaan Selesai
     */
    public function history(Request $request)
    {
        $user = $request->user();
        if ($user->role === 'kurir') {
            $history = Service::where('kurir_id', $user->id)
                ->whereNotIn('status', ['kurir_mengambil', 'kurir_membawa', 'kurir_mengembalikan'])
                ->with(['customer', 'details.sparepart', 'serviceFee', 'warranty', 'kurir'])
                ->latest()
                ->limit(50)
                ->get();
        } else {
            $history = Service::where('teknisi_id', $user->id)
                ->whereIn('status', ['selesai', 'batal', 'tidak_bisa_diperbaiki', 'dikembalikan', 'pelanggan_menerima'])
                ->with(['customer', 'details.sparepart', 'serviceFee', 'warranty', 'kurir'])
                ->latest()
                ->limit(50)
                ->get();
        }

        return response()->json($history);
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out successfully']);
    }
}
