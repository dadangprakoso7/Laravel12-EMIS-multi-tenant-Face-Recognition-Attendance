<?php

namespace App\Http\Controllers\Santri;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pendidik;
use App\Models\Santri;
use App\Models\AbsenPendidik;

use App\Models\Periode;
use App\Models\Spp;
use App\Models\AbsenSantri;
use App\Models\SesiPembelajaran;
use Illuminate\Support\Facades\Auth;
use App\Helpers\Whatsapp;
use Carbon\Carbon;

use Illuminate\Support\Facades\DB;

class SantriController extends Controller
{
    public function profile()
    {
        $userL = Auth::guard("santri")->user();

        // Ambil data santri dengan join ke tabel rombel
        $row = Santri::where("santris.nis", $userL->nis)
            ->join("rombels", "santris.rombel_id", "=", "rombels.id")
            ->select("santris.*", "rombels.nama_rombel")
            ->first(); // Gunakan first() karena kita hanya perlu 1 record

        if (!$row) {
            return redirect()
                ->route("santri.dashboard")
                ->with("danger", "User tidak ditemukan");
        }

        if ($userL->role !== "admin" && $row->nis !== $userL->nis) {
            return redirect()
                ->route("santri.dashboard")
                ->with("danger", "Anda tidak memiliki akses ke data ini");
        }

        return view("santri.santri-detail", [
            "row" => $row,
            "title" => "Profil Santri",
        ]);
    }

    public function spp()
    {
        $userL = Auth::guard("santri")->user();
        $rows = DB::table("spps")
            ->join("santris", "spps.nis", "=", "santris.nis")
            ->join("periodes", "spps.periode_id", "=", "periodes.id")
            ->select(
                "spps.*",
                "santris.nama_santri",
                "periodes.bulan",
                "periodes.tahun",
            )
            ->where("spps.nis", $userL->nis)
            ->get();

        // $santris = Santri::get();
        $periodes = Periode::get();

        return view("santri.spp", compact("rows", "periodes"));
    }

    public function absen(Request $request)
    {
        $user = Auth::guard("santri")->user();

        // Default tanggal hari ini
        $defaultTanggal = now()->format("Y-m-d");

        // Ambil sesi aktif pertama sebagai default
        $defaultSesi = SesiPembelajaran::where("nspq", $user->nspq)
            ->where("status", "active")
            ->first();

        // Tangani parameter pencarian
        $tanggal_absensi = $request->input("tanggal_absensi", $defaultTanggal);
        $sesi_pembelajaran_id = $request->input(
            "sesi_pembelajaran_id",
            $defaultSesi ? $defaultSesi->id : null,
        );

        // Query data santri dengan absensi
        $rows = Santri::where("santris.nis", $user->nis)
            ->rightJoin("absen_santris", function ($join) use (
                $tanggal_absensi,
                $sesi_pembelajaran_id,
            ) {
                $join
                    ->on("absen_santris.nis", "=", "santris.nis")
                    ->where("absen_santris.tanggal_absen", $tanggal_absensi)
                    ->where(
                        "absen_santris.sesi_pembelajaran_id",
                        $sesi_pembelajaran_id,
                    );
            })
            ->select([
                "santris.id as santri_id",
                "santris.nama_santri",
                "santris.nis",
                "absen_santris.id as absensi_id",
                "absen_santris.absen_masuk",
                "absen_santris.absen_pulang",
                "absen_santris.tanggal_absen",
                "absen_santris.sesi_pembelajaran_id",
                "absen_santris.status",
            ])
            ->get();

        $searchParams = [
            "tanggal_absensi" => $tanggal_absensi,
            "sesi_pembelajaran_id" => $sesi_pembelajaran_id,
        ];

        $sesis = SesiPembelajaran::where("nspq", $user->nspq)->get();
        $sesiCek = $sesi_pembelajaran_id
            ? SesiPembelajaran::find($sesi_pembelajaran_id)
            : null;

        return view("santri.absen-santri", [
            // Ubah nama view jika perlu
            "rows" => $rows,
            "sesis" => $sesis,
            "sesiCek" => $sesiCek,
            "title" => "Absen Santri", // Ubah judul
            "searchParams" => $searchParams,
        ]);
    }
}
