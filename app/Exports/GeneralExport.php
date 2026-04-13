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
                ucfirst($row->status),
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

        return [];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
