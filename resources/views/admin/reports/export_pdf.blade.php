<!DOCTYPE html>
<html>
<head>
    <title>Laporan - Bakun Cell</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #14325a; padding-bottom: 20px; }
        .header h1 { margin: 0; color: #14325a; font-size: 24px; }
        .header p { margin: 5px 0; color: #666; }
        .info { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background-color: #f8fafc; color: #14325a; font-weight: bold; text-align: left; border: 1px solid #e2e8f0; padding: 10px; }
        td { border: 1px solid #e2e8f0; padding: 10px; vertical-align: top; }
        .text-right { text-align: right; }
        .footer { text-align: center; font-size: 10px; color: #999; margin-top: 50px; }
        .status-badge { padding: 3px 8px; border-radius: 4px; font-size: 10px; font-weight: bold; text-transform: uppercase; }
        .status-pending { background-color: #fef3c7; color: #d97706; }
        .status-proses { background-color: #dbeafe; color: #2563eb; }
        .status-selesai { background-color: #dcfce7; color: #16a34a; }
        .status-batal { background-color: #fee2e2; color: #dc2626; }
        .status-tidak_bisa_diperbaiki { background-color: #fee2e2; color: #dc2626; }
        .status-dikembalikan { background-color: #f3f4f6; color: #4b5563; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN {{ strtoupper($type) }}</h1>
        <p>Bakun Cell - Management System</p>
        <p>Tanggal Cetak: {{ date('d F Y H:i') }}</p>
    </div>

    <div class="info">
        @if(isset($filters['start_date']) || isset($filters['end_date']))
            <strong>Periode:</strong> {{ $filters['start_date'] ?? '...' }} s/d {{ $filters['end_date'] ?? '...' }}<br>
        @endif
        @if(isset($filters['status']) && $filters['status'] !== 'all')
            <strong>Status:</strong> {{ ucwords(str_replace('_', ' ', $filters['status'])) }}<br>
        @endif
        @if(isset($filters['role']) && $filters['role'] !== 'all')
            <strong>Role:</strong> {{ ucfirst($filters['role']) }}
        @endif
    </div>

    <table>
        <thead>
            <tr>
                @if($type === 'service')
                    <th>No. Ref</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Device</th>
                    <th>Teknisi</th>
                    <th>Status</th>
                    <th class="text-right">Total</th>
                @elseif($type === 'sparepart')
                    <th>Nama Sparepart</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th class="text-right">H. Beli</th>
                    <th class="text-right">H. Jual</th>
                    <th class="text-right">Margin</th>
                @elseif($type === 'user')
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Phone</th>
                    <th>Join Date</th>
                @elseif($type === 'teknisi')
                    <th>Nama Teknisi</th>
                    <th>Email</th>
                    <th>Total Tugas</th>
                    <th>Selesai</th>
                    <th>Aktif</th>
                    <th>Ringan</th>
                    <th>Sedang</th>
                    <th>Berat</th>
                    <th>Klaim Garansi</th>
                    <th class="text-right">Pendapatan Jasa</th>
                @elseif($type === 'garansi')
                    <th>No. Ref</th>
                    <th>Pelanggan</th>
                    <th>Device</th>
                    <th>Tipe Garansi</th>
                    <th>{{ ($filters['status'] ?? '') === 'aktif' ? 'Mulai Garansi' : 'Tanggal Klaim' }}</th>
                    <th>Status</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @php $totalAmount = 0; @endphp
            @forelse($data as $row)
                <tr>
                    @if($type === 'service')
                        <td><strong>{{ $row->no_referensi }}</strong></td>
                        <td>{{ $row->created_at->format('d/m/y') }}</td>
                        <td>{{ $row->customer->name ?? '-' }}</td>
                        <td>{{ $row->jenis_perangkat }}</td>
                        <td>{{ $row->teknisi->name ?? '-' }}</td>
                        @php
                            $displayStatus = in_array($row->status, ['penugasan', 'pemeriksaan', 'perbaikan', 'sparepart']) ? 'proses' : $row->status;
                        @endphp
                        <td><span class="status-badge status-{{ $displayStatus }}">{{ str_replace('_', ' ', $displayStatus) }}</span></td>
                        <td class="text-right">Rp {{ number_format($row->total_biaya, 0, ',', '.') }}</td>
                        @php $totalAmount += $row->total_biaya; @endphp
                    @elseif($type === 'sparepart')
                        <td><strong>{{ $row->nama_sparepart }}</strong></td>
                        <td>{{ $row->kategori }}</td>
                        <td>{{ $row->stok }}</td>
                        <td class="text-right">{{ number_format($row->harga_beli, 0, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($row->harga_jual, 0, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($row->harga_jual - $row->harga_beli, 0, ',', '.') }}</td>
                    @elseif($type === 'user')
                        <td><strong>{{ $row->name }}</strong></td>
                        <td>{{ $row->email }}</td>
                        <td>{{ ucfirst($row->role) }}</td>
                        <td>{{ $row->phone ?? '-' }}</td>
                        <td>{{ $row->created_at->format('d/m/Y') }}</td>
                    @elseif($type === 'teknisi')
                        <td><strong>{{ $row->name }}</strong></td>
                        <td>{{ $row->email }}</td>
                        <td>{{ $row->total_tasks }}</td>
                        <td>{{ $row->completed_tasks }}</td>
                        <td>{{ $row->active_tasks }}</td>
                        <td>{{ $row->ringan_tasks ?? 0 }}</td>
                        <td>{{ $row->sedang_tasks ?? 0 }}</td>
                        <td>{{ $row->berat_tasks ?? 0 }}</td>
                        <td>{{ $row->claim_tasks ?? 0 }}</td>
                        <td class="text-right">Rp {{ number_format($row->revenue_generated, 0, ',', '.') }}</td>
                    @elseif($type === 'garansi')
                        @if(($filters['status'] ?? '') === 'aktif')
                            <td><strong>{{ $row->no_referensi }}</strong></td>
                            <td>{{ $row->customer->name ?? '-' }}</td>
                            <td>{{ $row->jenis_perangkat }}</td>
                            <td>{{ $row->warranty->kategori_garansi ?? '-' }}</td>
                            <td>{{ $row->tanggal_selesai ? $row->tanggal_selesai->format('d/m/Y') : '-' }}</td>
                            <td><span class="status-badge status-selesai">Aktif</span></td>
                        @else
                            <td><strong>{{ optional($row->originalService)->no_referensi ?? '-' }}</strong></td>
                            <td>{{ optional($row->originalService->customer)->name ?? '-' }}</td>
                            <td>{{ optional($row->originalService)->jenis_perangkat ?? '-' }}</td>
                            <td>{{ optional($row->originalService->warranty)->kategori_garansi ?? '-' }}</td>
                            <td>{{ $row->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @php
                                    $isSelesai = ($row->status === 'selesai' || (optional($row->originalService)->status === 'selesai'));
                                @endphp
                                <span class="status-badge status-{{ $isSelesai ? 'selesai' : $row->status }}">{{ $isSelesai ? 'Selesai' : str_replace('_', ' ', $row->status) }}</span>
                            </td>
                        @endif
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $type === 'service' ? 7 : ($type === 'sparepart' ? 6 : ($type === 'teknisi' ? 6 : ($type === 'garansi' ? 6 : 5))) }}" style="text-align: center; padding: 20px;">
                        Tidak ada data yang ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if($type === 'service' && $data->count() > 0)
            <tfoot>
                <tr>
                    <th colspan="6" class="text-right">TOTAL PENDAPATAN</th>
                    <th class="text-right">Rp {{ number_format($totalAmount, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        @endif
    </table>

    <div class="footer">
        Laporan ini dihasilkan secara otomatis oleh Sistem Manajemen Bakun Cell.
    </div>
</body>
</html>
