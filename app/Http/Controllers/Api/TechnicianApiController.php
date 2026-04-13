<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\User;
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
            ->whereIn('status', ['pending', 'proses']) // Correct workflow might allow 'pending' if already assigned
            ->with('customer')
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

        return response()->json($service->load(['customer', 'detailSpareparts'])); 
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
            'status' => 'required|in:proses,menunggu_sparepart,selesai,pengecekan',
            'deskripsi_perbaikan' => 'nullable|string',
        ]);

        $service->update([
            'status' => $request->status,
            'deskripsi_perbaikan' => $request->deskripsi_perbaikan,
            'tanggal_selesai' => $request->status === 'selesai' ? now() : $service->tanggal_selesai,
        ]);

        return response()->json([
            'message' => 'Status berhasil diperbarui',
            'service' => $service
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
            ->where('status', 'selesai')
            ->with('customer')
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
