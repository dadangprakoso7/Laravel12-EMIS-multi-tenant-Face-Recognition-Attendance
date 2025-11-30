<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Keuangan;
use App\Models\Periode;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth; // <-- Penting: Impor Facade Auth

use Maatwebsite\Excel\Facades\Excel; // ⬅ WAJIB!
use App\Exports\KeuanganExport;

class KeuanganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $userL = Auth::user();
        $rows = Keuangan::orderBy("tanggal_transaksi", "desc")
            ->where("nspq", $userL->nspq)
            ->orderBy("update_at", "desc")
            ->get();

        $totalPemasukan = Keuangan::sum("pemasukan") ?? 0;
        $totalPengeluaran = Keuangan::sum("pengeluaran") ?? 0;
        $saldoAkhir = $totalPemasukan - $totalPengeluaran;

        $periodes = Periode::get();

        return view("user.admin.keuangan", compact("rows"), [
            "title" => "Semua Kurikulum",
            "saldoAkhir" => $saldoAkhir,
            "periodes" => $periodes,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            "tanggal_transaksi" => "required",
            "tipe" => "required|string|",
            "nominal" => "required|numeric",
            "deskripsi" => "required",
        ]);

        $userL = Auth::user();

        try {
            if ($validated["tipe"] == "pemasukan") {
                $pemasukan = $validated["nominal"];
                $pengeluaran = null;
            } else {
                $pemasukan = null;
                $pengeluaran = $validated["nominal"];
            }

            $tanggal = $validated["tanggal_transaksi"];
            $bulan = date("m", strtotime($tanggal)); // contoh: '07'
            $tahun = date("Y", strtotime($tanggal)); // contoh: '2025'
            $periode = Periode::where("bulan", $bulan)
                ->where("tahun", $tahun)
                ->orWhere("status", "on-going")
                ->orderBy("tahun", "desc")
                ->orderBy("bulan", "desc")
                ->first();

            $kurikulum = Keuangan::create([
                "deskripsi" => $validated["deskripsi"],
                "tanggal_transaksi" => $validated["tanggal_transaksi"],
                "pemasukan" => $pemasukan,
                "pengeluaran" => $pengeluaran,
                "status" => "on-process",
                "nspq" => $userL->nspq,
                "periode_id" => $periode->id,
            ]);

            return redirect()
                ->route("admin.keuangan")
                ->with("success", "transaksi berhasil ditambahkan.");
        } catch (\Exception $e) {
            return back()
                ->with(
                    "danger",
                    "Gagal menambahkan transaksi: " . $e->getMessage(),
                )
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            Keuangan::where("id", $id)->delete();

            return redirect()
                ->route("admin.keuangan")
                ->with("success", "Transaksi berhasil dihapus");
        } catch (\Exception $e) {
            return redirect()
                ->route("admin.keuangan")
                ->with(
                    "error",
                    "Gagal menghapus Transaksi: " . $e->getMessage(),
                );
        }
    }

    public function exportKeuangan(Request $request)
    {
        $periode = Periode::find($request->periode_id);
        $filename =
            "data_keuangan_" .
            strtolower($periode->bulan) .
            "_" .
            $periode->tahun .
            ".xlsx";

        return Excel::download(
            new KeuanganExport($request->periode_id),
            $filename,
        );
    }
}
