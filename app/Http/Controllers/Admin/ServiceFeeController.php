<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceFee;
use Illuminate\Http\Request;

class ServiceFeeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $query = ServiceFee::query();

        if ($search) {
            $query->where('nama_biaya', 'like', "%{$search}%");
        }

        $serviceFees = $query->latest()->paginate(5)->withQueryString();
        $totalFees = ServiceFee::count();

        return view('admin.service_fees.index', compact('serviceFees', 'totalFees', 'search'));
    }

    public function create()
    {
        return view('admin.service_fees.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_biaya' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'estimasi_waktu' => 'required|integer|min:1',
        ]);

        ServiceFee::create($request->all());

        return redirect()->route('admin.service_fees.index')->with('success', 'Biaya jasa berhasil ditambahkan.');
    }

    public function edit(ServiceFee $serviceFee)
    {
        return view('admin.service_fees.edit', compact('serviceFee'));
    }

    public function update(Request $request, ServiceFee $serviceFee)
    {
        $request->validate([
            'nama_biaya' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'estimasi_waktu' => 'required|integer|min:1',
        ]);

        $serviceFee->update($request->all());

        return redirect()->route('admin.service_fees.index')->with('success', 'Biaya jasa berhasil diperbarui.');
    }

    public function destroy(ServiceFee $serviceFee)
    {
        $serviceFee->delete();
        return back()->with('success', 'Biaya jasa berhasil dihapus.');
    }
}
