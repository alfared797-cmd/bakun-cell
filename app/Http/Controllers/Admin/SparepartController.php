<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sparepart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SparepartController extends Controller
{
    public function index(Request $request)
    {
        // Auto-process expired indents
        \App\Models\Service::processExpiredIndents();

        $search = $request->query('search');
        $sort = $request->query('sort', 'terbaru');
        $kritis = $request->query('kritis');

        $query = Sparepart::query();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama_sparepart', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($kritis) {
            $query->where('stok', '<', 5);
        }

        if ($sort == 'terlama') {
            $query->oldest();
        } else {
            $query->latest();
        }

        $spareparts = $query->paginate(5)->withQueryString();
        
        $totalSpareparts = Sparepart::count();
        $stokMenipis = Sparepart::where('stok', '<', 5)->count();
        $stokAman = Sparepart::where('stok', '>=', 5)->count();

        $indentRequests = \App\Models\Service::where('status_indent', 'requested')
            ->with(['customer', 'teknisi'])
            ->latest()
            ->get();

        $activeIndents = \App\Models\Service::where('is_indent', true)
            ->where('status_indent', 'confirmed')
            ->with(['customer', 'teknisi'])
            ->latest()
            ->get();

        return view('admin.spareparts.index', compact(
            'spareparts', 'totalSpareparts', 'stokMenipis', 'stokAman', 'search', 'sort', 'kritis', 'indentRequests', 'activeIndents'
        ));
    }

    public function create()
    {
        return view('admin.spareparts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_sparepart' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'stok_indent' => 'nullable|integer|min:0',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $data['image_url'] = $request->file('image')->store('spareparts', 'public');
        }

        Sparepart::create($data);

        return redirect()->route('admin.spareparts.index')->with('success', 'Sparepart berhasil ditambahkan.');
    }

    public function edit(Sparepart $sparepart)
    {
        return view('admin.spareparts.edit', compact('sparepart'));
    }

    public function update(Request $request, Sparepart $sparepart)
    {
        $request->validate([
            'nama_sparepart' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'stok_indent' => 'nullable|integer|min:0',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            if ($sparepart->image_url) {
                Storage::disk('public')->delete($sparepart->image_url);
            }
            $data['image_url'] = $request->file('image')->store('spareparts', 'public');
        }

        $sparepart->update($data);

        return redirect()->route('admin.spareparts.index')->with('success', 'Sparepart berhasil diperbarui.');
    }

    public function destroy(Sparepart $sparepart)
    {
        $sparepart->delete();
        return back()->with('success', 'Sparepart berhasil dihapus.');
    }

    public function approveIndent(Request $request, \App\Models\Service $service)
    {
        $request->validate([
            'harga_sparepart_indent' => 'required|numeric|min:0',
            'estimasi_hari_indent' => 'required|integer|min:1',
        ]);

        $service->update([
            'harga_sparepart_indent' => $request->harga_sparepart_indent,
            'estimasi_hari_indent' => $request->estimasi_hari_indent,
            'status_indent' => 'approved',
            'status' => 'menunggu_persetujuan_pelanggan',
            'persetujuan_biaya' => 'pending',
        ]);

        return back()->with('success', 'Rincian indent sparepart berhasil dikirim ke pelanggan.');
    }
}
