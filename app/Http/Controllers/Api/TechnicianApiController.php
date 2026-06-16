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

        if ($user->role !== 'teknisi') {
            return response()->json(['message' => 'Akses ditolak. Anda bukan teknisi.'], 403);
        }

        $token = $user->createToken($request->device_name)->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone
            ]
        ]);
    }

    /**
     * Daftar Tugas Teknisi
     */
    public function tasks(Request $request)
    {
        $tasks = Service::where('teknisi_id', $request->user()->id)
            ->whereIn('status', ['pending', 'penugasan', 'pemeriksaan', 'perbaikan', 'sparepart', 'claim garansi', 'menunggu_persetujuan_pelanggan', 'pelanggan_menyetujui'])
            ->with(['customer', 'details.sparepart', 'serviceFee', 'warranty'])
            ->latest()
            ->get();

        return response()->json($tasks);
    }

    /**
     * Detail Tugas
     */
    public function taskDetail(Service $service)
    {
        // Ensure this task belongs to the technician
        if ($service->teknisi_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Automatic status update to 'pemeriksaan' if it's currently 'penugasan'
        if ($service->status === 'penugasan') {
            $service->update(['status' => 'pemeriksaan']);
        }

        return response()->json($service->load(['customer', 'details.sparepart', 'serviceFees', 'warranty'])); 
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
        if ($service->teknisi_id !== auth()->id()) {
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
        ]);

        $biayaJasa = 0;
        $estimasiWaktu = 0;
        if ($request->has('service_fee_ids')) {
            $service->serviceFees()->sync($request->service_fee_ids);
            $fees = ServiceFee::whereIn('id', $request->service_fee_ids)->get();
            $biayaJasa = $fees->sum('harga');
            $estimasiWaktu = $fees->sum('estimasi_waktu');
        } else {
            // Calculate from existing if not provided
            $biayaJasa = $service->serviceFees()->sum('harga');
            $estimasiWaktu = $service->serviceFees()->sum('estimasi_waktu');
        }

        $totalBiaya = $biayaJasa + floatval($service->biaya_antar_jemput ?? 0);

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
        $history = Service::where('teknisi_id', $request->user()->id)
            ->whereIn('status', ['selesai', 'batal', 'tidak_bisa_diperbaiki', 'dikembalikan', 'pelanggan_menerima'])
            ->with(['customer', 'details.sparepart', 'serviceFee', 'warranty'])
            ->latest()
            ->limit(50)
            ->get();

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
