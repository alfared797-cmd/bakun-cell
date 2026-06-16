<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class GeneralExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $data;
    protected $type;

    public function __construct($data, $type)
    {
        $this->data = $data;
        $this->type = $type;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        if ($this->type === 'service') {
            return [
                'No. Referensi',
                'Tanggal',
                'Pelanggan',
                'Device',
                'Keluhan',
                'Teknisi',
                'Status',
                'Total Biaya',
            ];
        }

        if ($this->type === 'sparepart') {
            return [
                'Nama Sparepart',
                'Kategori',
                'Stok',
                'Harga Beli',
                'Harga Jual',
                'Margin',
            ];
        }

        if ($this->type === 'user') {
            return [
                'Nama',
                'Email',
                'Role',
                'Telepon',
                'Tanggal Join',
            ];
        }

        if ($this->type === 'teknisi') {
            return [
                'Nama Teknisi',
                'Email',
                'Total Tugas',
                'Tugas Selesai',
                'Tugas Aktif',
                'Tugas Ringan',
                'Tugas Sedang',
                'Tugas Berat',
                'Klaim Garansi',
                'Total Pendapatan Jasa',
            ];
        }

        if ($this->type === 'garansi') {
            return [
                'No. Referensi',
                'Pelanggan',
                'Device',
                'Kategori Garansi',
                'Waktu Klaim',
                'Keluhan Klaim',
                'Status',
            ];
        }

        return [];
    }

    public function map($row): array
    {
        if ($this->type === 'service') {
            return [
                $row->no_referensi,
                $row->created_at->format('d/m/Y'),
                $row->customer->name ?? '-',
                $row->jenis_perangkat,
                $row->keluhan_utama,
                $row->teknisi->name ?? '-',
                in_array($row->status, ['penugasan', 'pemeriksaan', 'perbaikan', 'sparepart']) ? 'Proses' : ucwords(str_replace('_', ' ', $row->status)),
                $row->total_biaya,
            ];
        }

        if ($this->type === 'sparepart') {
            return [
                $row->nama_sparepart,
                $row->kategori,
                $row->stok,
                $row->harga_beli,
                $row->harga_jual,
                $row->harga_jual - $row->harga_beli,
            ];
        }

        if ($this->type === 'user') {
            return [
                $row->name,
                $row->email,
                ucfirst($row->role),
                $row->phone ?? '-',
                $row->created_at->format('d/m/Y'),
            ];
        }

        if ($this->type === 'teknisi') {
            return [
                $row->name,
                $row->email,
                $row->total_tasks,
                $row->completed_tasks,
                $row->active_tasks,
                $row->ringan_tasks ?? 0,
                $row->sedang_tasks ?? 0,
                $row->berat_tasks ?? 0,
                $row->claim_tasks ?? 0,
                $row->revenue_generated,
            ];
        }

        if ($this->type === 'garansi') {
            if ($row instanceof \App\Models\Service) {
                return [
                    $row->no_referensi,
                    $row->customer->name ?? '-',
                    $row->jenis_perangkat,
                    $row->warranty->kategori_garansi ?? '-',
                    $row->tanggal_selesai ? $row->tanggal_selesai->format('d/m/Y H:i') : '-',
                    '-', // Keluhan
                    'Aktif', // Status
                ];
            }

            $isSelesai = ($row->status === 'selesai' || (optional($row->originalService)->status === 'selesai'));
            return [
                optional($row->originalService)->no_referensi ?? '-',
                optional($row->originalService->customer)->name ?? '-',
                optional($row->originalService)->jenis_perangkat ?? '-',
                optional($row->originalService->warranty)->kategori_garansi ?? '-',
                $row->created_at->format('d/m/Y H:i'),
                $row->keluhan,
                $isSelesai ? 'Selesai' : ucwords(str_replace('_', ' ', $row->status)),
            ];
        }

        return [];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
