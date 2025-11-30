<?php

namespace App\Exports;

use App\Models\Gaji;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class GajiExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    protected $periode_id;

    public function __construct($periode_id = null)
    {
        $this->periode_id = $periode_id;
    }

    

    public function collection()
    {
        $nspq = Auth::user()->nspq;

        return Gaji::with('pendidik', 'periode')
            ->where('nspq', $nspq)
            ->when($this->periode_id, function ($query) {
                $query->where('periode_id', $this->periode_id);
            })
            ->get()
            ->map(function ($item) {
                return [
                    'Nama Pendidik'   => optional($item->pendidik)->nama_pendidik ?? '-',
                    'NIP'             => $item->nip,
                    'Total Absensi'   => $item->total_absensi,
                    'Upah Harian'     => $item->upah_harian,
                    'Jabatan'         => $item->jabatan,
                    'Tunjangan'       => $item->tunjangan_jabatan,
                    'Bonus'           => $item->bonus,
                    'Bisaroh'         => $item->bisaroh,
                    'Total Gaji'      => $item->total,
                    'Tanggal Gaji'    => $item->tanggal_gaji,
                    'Periode'         => optional($item->periode)->bulan . ' ' . optional($item->periode)->tahun,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Nama Pendidik',
            'NIP',
            'Total Absensi',
            'Upah Harian',
            'Jabatan',
            'Tunjangan',
            'Bonus',
            'Bisaroh',
            'Total Gaji',
            'Tanggal Gaji',
            'Periode',
        ];
    }
}
