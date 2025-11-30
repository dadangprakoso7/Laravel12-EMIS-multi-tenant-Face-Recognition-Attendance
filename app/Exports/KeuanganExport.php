<?php

namespace App\Exports;

use App\Models\Keuangan;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class KeuanganExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    protected $periode_id;

    public function __construct($periode_id = null)
    {
        $this->periode_id = $periode_id;
    }

    public function collection()
    {
        $nspq = Auth::user()->nspq;

        return Keuangan::with('periode')
            ->where('nspq', $nspq)
            ->when($this->periode_id, function ($query) {
                $query->where('periode_id', $this->periode_id);
            })
            ->get()
            ->map(function ($item) {
                return [
                    'Tanggal Transaksi' => $item->tanggal_transaksi,
                    'Pemasukan'         => $item->pemasukan,
                    'Pengeluaran'       => $item->pengeluaran,
                    'Deskripsi'         => $item->deskripsi,
                    'Periode'           => optional($item->periode)->bulan . ' ' . optional($item->periode)->tahun,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Tanggal Transaksi',
            'Pemasukan',
            'Pengeluaran',
            'Deskripsi',
            'Periode',
        ];
    }
}
