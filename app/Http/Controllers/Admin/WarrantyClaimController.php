<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\WarrantyClaim;
use Illuminate\Http\Request;

class WarrantyClaimController extends Controller
{
    public function index(Request $request)
    {
        // Get all active warranties (Service finished with valid warranty) using DB-level date logic
        $activeWarranties = Service::where('services.status', 'selesai')
            ->whereNotNull('services.warranty_id')
            ->join('warranties', 'services.warranty_id', '=', 'warranties.id')
            ->select('services.*')
            ->whereRaw('DATE_ADD(services.tanggal_selesai, INTERVAL warranties.masa_berlaku_hari DAY) >= ?', [now()])
            ->with(['customer', 'warranty'])
            ->latest('services.tanggal_selesai')
            ->paginate(5, ['*'], 'page_active')
            ->withQueryString();

        // Active Claims (not selesai AND original service not selesai)
        $claims = WarrantyClaim::where('status', '!=', 'selesai')
            ->whereHas('originalService', function($q) {
                $q->where('status', '!=', 'selesai');
            })
            ->with(['originalService.customer', 'originalService.teknisi'])
            ->latest()
            ->paginate(5, ['*'], 'page_claims')
            ->withQueryString();

        // History Claims (status == selesai OR original service status == selesai)
        $search = $request->input('search');
        $historyClaimsQuery = WarrantyClaim::where(function($q) {
                $q->where('status', 'selesai')
                  ->orWhereHas('originalService', function($sq) {
                      $sq->where('status', 'selesai');
                  });
            })
            ->with(['originalService.customer', 'originalService.teknisi']);

        if ($search) {
            $historyClaimsQuery->where(function($q) use ($search) {
                $q->where('keluhan', 'like', "%{$search}%")
                  ->orWhereHas('originalService', function($sq) use ($search) {
                      $sq->where('no_referensi', 'like', "%{$search}%")
                         ->orWhere('jenis_perangkat', 'like', "%{$search}%")
                         ->orWhereHas('customer', function($cq) use ($search) {
                             $cq->where('name', 'like', "%{$search}%");
                         });
                  });
            });
        }

        $historyClaims = $historyClaimsQuery->latest()
            ->paginate(5, ['*'], 'page_history')
            ->withQueryString();

        return view('admin.warranty_claims.index', compact('activeWarranties', 'claims', 'historyClaims'));
    }

    public function show(WarrantyClaim $warrantyClaim)
    {
        $warrantyClaim->load(['originalService.customer', 'originalService.teknisi', 'newService']);
        return view('admin.warranty_claims.show', compact('warrantyClaim'));
    }
}
