<?php

namespace App\Http\Controllers\Pendidik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pendidik;
use App\Models\Santri;
use App\Models\AbsenPendidik;

use App\Models\Periode;
use App\Models\AbsenSantri;
use App\Models\SesiPembelajaran;
use Illuminate\Support\Facades\Auth;
use App\Helpers\Whatsapp;
use Carbon\Carbon;

use Illuminate\Support\Facades\DB;

class PendidikController extends Controller
{
    public function profile()
    {
        $userL = Auth::guard("pendidik")->user();

        $row = Pendidik::where("nip", $userL->nip)->get();
        if ($row->isEmpty()) {
            return redirect()
                ->route("pendidik.dashboard")
                ->with("danger", "User tidak ditemukan");
        }

        if ($userL->role !== "admin" && $row[0]->nip !== $userL->nip) {
            return redirect()
                ->route("pendidik.dashboard")
                ->with("danger", "Anda tidak memiliki akses ke data ini");
        }
        return view("pendidik.pendidik-detail", compact("row"), [
            "title" => "",
        ]);
    }

    public function gaji()
    {
        $userL = Auth::guard("pendidik")->user();
        $rows = DB::table("gajis")
            ->join("pendidiks", "gajis.nip", "=", "pendidiks.nip")
            ->join("periodes", "gajis.periode_id", "=", "periodes.id")
            ->select(
                "gajis.*",
                "pendidiks.nama_pendidik",
                "periodes.bulan",
                "periodes.tahun",
            )
            ->where("gajis.nip", $userL->nip)
            ->get();

        // $pendidiks = Pendidik::get();
        $periodes = Periode::get();

        // return view(
        //     "user.admin.gaji",
        //     compact("rows", "pendidiks", "periodes"),
        // );
        return view("pendidik.gaji", compact("rows", "periodes"));
    }

    public function absen(Request $request)
    {
        $user = Auth::guard("pendidik")->user();

        // Default tanggal hari ini
        $defaultTanggal = now()->format("Y-m-d");

        // Ambil sesi aktif pertama sebagai default
        $defaultSesi = SesiPembelajaran::where("nip", $user->nip)
            ->where("status", "active")
            ->first();

        // Tangani parameter pencarian
        $tanggal_absensi = $request->input("tanggal_absensi", $defaultTanggal);
        $sesi_pembelajaran_id = $request->input(
            "sesi_pembelajaran_id",
            $defaultSesi ? $defaultSesi->id : null,
        );

        // Query data pendidik dengan absensi
        $rows = Pendidik::where("pendidiks.nip", $user->nip)
            ->rightjoin("absen_pendidiks", function ($join) use (
                $tanggal_absensi,
                $sesi_pembelajaran_id,
            ) {
                $join
                    ->on("absen_pendidiks.nip", "=", "pendidiks.nip")
                    ->where("absen_pendidiks.tanggal_absen", $tanggal_absensi)
                    ->where(
                        "absen_pendidiks.sesi_pembelajaran_id",
                        $sesi_pembelajaran_id,
                    );
            })
            ->select([
                "pendidiks.id as pendidik_id",
                "pendidiks.nama_pendidik",
                "pendidiks.nip",
                "absen_pendidiks.id as absensi_id",
                "absen_pendidiks.absen_masuk",
                "absen_pendidiks.absen_pulang",
                "absen_pendidiks.tanggal_absen",
                "absen_pendidiks.sesi_pembelajaran_id",
                "absen_pendidiks.status",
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

        return view("pendidik.absen-pendidik", [
            "rows" => $rows,
            "sesis" => $sesis,
            "sesiCek" => $sesiCek,
            "title" => "Absen Pendidik",
            "searchParams" => $searchParams,
        ]);
    }
}
