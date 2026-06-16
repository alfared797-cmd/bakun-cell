<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class SettingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $shopLat = \App\Models\Setting::where('key', 'shop_latitude')->value('value') ?? '-0.506568';
        $shopLng = \App\Models\Setting::where('key', 'shop_longitude')->value('value') ?? '101.437790';
        $defaultBiayaCek = \App\Models\Setting::where('key', 'default_biaya_cek_awal')->value('value') ?? '20000';

        return view('admin.settings.index', compact('user', 'shopLat', 'shopLng', 'defaultBiayaCek'));
    }

    public function updateShop(Request $request)
    {
        $request->validate([
            'shop_latitude' => 'required|numeric',
            'shop_longitude' => 'required|numeric',
            'default_biaya_cek_awal' => 'required|numeric|min:0',
        ]);

        \App\Models\Setting::updateOrCreate(
            ['key' => 'shop_latitude'],
            ['value' => $request->shop_latitude]
        );
        \App\Models\Setting::updateOrCreate(
            ['key' => 'shop_longitude'],
            ['value' => $request->shop_longitude]
        );
        \App\Models\Setting::updateOrCreate(
            ['key' => 'default_biaya_cek_awal'],
            ['value' => $request->default_biaya_cek_awal]
        );

        return back()->with('success', 'Pengaturan toko berhasil diperbarui.');
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            // Email is disabled based on the UI screenshot
        ]);

        $user->name = $request->name;
        // Check if phone exists on user table. From earlier contexts, phone is added in migration.
        // If phone column doesn't exist, this might fail. We will wrap or assume it exists.
        // Assuming phone field exists in DB based on earlier seeder edits.
        if (in_array('phone', $user->getFillable()) || \Schema::hasColumn('users', 'phone')) {
            $user->phone = $request->phone;
        }

        $user->save();

        return back()->with('status', 'profile-updated')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'password-updated')->with('success', 'Password berhasil diubah.');
    }
}
