<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Warranty;
use Illuminate\Http\Request;

class WarrantyController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $sort = $request->query('sort', 'terbaru');

        $query = Warranty::query();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('kategori_garansi', 'like', "%{$search}%")
                  ->orWhere('deskripsi_garansi', 'like', "%{$search}%");
            });
        }

        if ($sort === 'terlama') {
            $query->oldest();
        } else {
            $query->latest();
        }

        $warranties = $query->paginate(10)->withQueryString();
        $totalWarranties = Warranty::count();

        return view('admin.warranties.index', compact('warranties', 'search', 'sort', 'totalWarranties'));
    }

    public function create()
    {
        return view('admin.warranties.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_garansi' => 'required|string|max:255|unique:warranties',
            'deskripsi_garansi' => 'nullable|string',
            'masa_berlaku_hari' => 'required|integer|min:0',
        ]);

        Warranty::create($request->all());

        return redirect()->route('admin.warranties.index')->with('success', 'Kategori Garansi berhasil ditambahkan.');
    }

    public function edit(Warranty $warranty)
    {
        return view('admin.warranties.edit', compact('warranty'));
    }

    public function update(Request $request, Warranty $warranty)
    {
        $request->validate([
            'kategori_garansi' => 'required|string|max:255|unique:warranties,kategori_garansi,' . $warranty->id,
            'deskripsi_garansi' => 'nullable|string',
            'masa_berlaku_hari' => 'required|integer|min:0',
        ]);

        $warranty->update($request->all());

        return redirect()->route('admin.warranties.index')->with('success', 'Kategori Garansi berhasil diperbarui.');
    }

    public function destroy(Warranty $warranty)
    {
        $warranty->delete();

        return back()->with('success', 'Kategori Garansi berhasil dihapus.');
    }
}
