<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Keuangan;
use App\Models\Periode;
use App\Models\Gaji;
use App\Models\Santri;

use App\Helpers\Whatsapp;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth; // <-- Penting: Impor Facade Auth

class SppController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $userL = Auth::user();
        $rows = DB::table("spps")
            ->join("santris", "spps.nis", "=", "santris.nis")
            ->join("periodes", "spps.periode_id", "=", "periodes.id")
            ->select(
                "spps.*",
                "santris.nama_santri",
                "periodes.bulan",
                "periodes.tahun",
            )
            ->where("spps.nspq", $userL->nspq)
            ->get();

        // $santris = Santri::get();
        $periodes = Periode::get();

        return view("user.admin.spp", compact("rows", "periodes"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $userL = Auth::user();

        $santris = Santri::where("nspq", $userL->nspq)->get();
        $periodes = Periode::get();

        return view("user.admin.spp-create", compact("santris", "periodes"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            "nis" => "required|exists:santris,nis",
            "periode_id" => "required|exists:periodes,id",
        ]);

        $userL = Auth::user();

        try {
            // Cek apakah pendidik sudah menerima gaji di periode ini
            $existingGaji = DB::table("spps")
                ->where("nis", $validated["nis"])
                ->where("periode_id", $validated["periode_id"])
                ->exists();

            if ($existingGaji) {
                return back()
                    ->with(
                        "danger",
                        "Santri sudah membayar spp untuk periode ini",
                    )
                    ->withInput();
            }

            // Ambil data pendidik
            $santri = DB::table("santris")
                ->where("nis", $validated["nis"])
                ->first();

            if (!$santri) {
                return back()
                    ->with("danger", "Data Santri tidak ditemukan")
                    ->withInput();
            }

            $targetPhone = $santri->telepon_santri; // pastikan field `phone` ada di tabel users
            $message =
                "Santri *{$santri->nama_santri}* telah *melakukan pembayaran SPP pada " .
                now()->format("Y-m-d H:i");

            Whatsapp::send($targetPhone, $message);

            // Ambil data periode untuk deskripsi
            $periode = DB::table("periodes")
                ->where("id", $validated["periode_id"])
                ->first();

            DB::beginTransaction();

            // Simpan data gaji
            $gajiId = DB::table("spps")->insertGetId([
                "nis" => $validated["nis"],
                "periode_id" => $validated["periode_id"],
                "tanggal_bayar" => now()->format("Y-m-d"),
                "total" => $santri->tarif_spp,
                "nspq" => $userL->nspq,
                "status" => "on-process",
                "created_at" => now(),
                "updated_at" => now(),
            ]);

            // Buat deskripsi untuk keuangan
            $deskripsi = "Spp {$santri->nama_santri} bulan {$periode->bulan} {$periode->tahun}";

            // Simpan data keuangan
            DB::table("keuangans")->insert([
                "tanggal_transaksi" => now()->format("Y-m-d"),
                "pemasukan" => $santri->tarif_spp,
                "jenis_transaksi" => "spp",
                "kode_transaksi" => $gajiId,
                "nspq" => $userL->nspq,
                "status" => "on-process",
                "periode_id" => $validated["periode_id"],
                "deskripsi" => $deskripsi, // Tambahkan deskripsi
                "created_at" => now(),
                "updated_at" => now(),
            ]);

            DB::commit();

            return redirect()
                ->route("admin.spp")
                ->with("success", "Data SPP berhasil ditambahkan");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->with(
                    "danger",
                    "Gagal menambahkan data SPP: " . $e->getMessage(),
                )
                ->withInput();
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::beginTransaction();

        try {
            // 1. Hapus data keuangan terkait gaji ini
            DB::table("keuangans")
                ->where("jenis_transaksi", "spp")
                ->where("kode_transaksi", $id)
                ->delete();

            // 2. Hapus data gaji
            DB::table("spps")->where("id", $id)->delete();

            DB::commit();

            return redirect()
                ->route("admin.spp")
                ->with("success", "Data SPP berhasil dihapus");
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->route("admin.spp")
                ->with(
                    "danger",
                    "Gagal menghapus data SPP: " . $e->getMessage(),
                );
        }
    }
}
