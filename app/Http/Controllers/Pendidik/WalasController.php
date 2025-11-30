<?php

namespace App\Http\Controllers\Pendidik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pendidik;
use App\Models\Santri;
use App\Models\AbsenPendidik;

use App\Models\Periode;
use App\Models\Rombel;
use App\Models\AbsenSantri;
use App\Models\SesiPembelajaran;
use Illuminate\Support\Facades\Auth;
use App\Helpers\Whatsapp;
use Carbon\Carbon;

use Illuminate\Support\Facades\DB;

class WalasController extends Controller
{
    public function rombel()
    {
        $userL = Auth::guard("pendidik")->user();

        // Query dasar dengan join
        $query = Rombel::leftJoin(
            "pendidiks",
            "rombels.nip",
            "=",
            "pendidiks.nip",
        )
            ->select("rombels.*", "pendidiks.nama_pendidik")
            ->orderBy("rombels.updated_at", "desc");

        if ($userL && $userL->role === "admin") {
            $rows = $query->get();
        } else {
            $rows = $query->where("rombels.nip", $userL->nip)->get();
        }

        return view("pendidik/rombel", compact("rows"), [
            "title" => "Semua rombel",
        ]);
    }

    public function santri()
    {
        $userL = Auth::guard("pendidik")->user();

        if ($userL && $userL->role === "admin") {
            $rows = Santri::orderBy("updated_at", "desc")->get();
        } else {
            // Dapatkan ID rombel yang diajar oleh pendidik
            $rombelIds = Rombel::where("nip", $userL->nip)
                ->pluck("id")
                ->toArray();

            // Ambil santri yang berada di rombel tersebut
            $rows = Santri::whereIn("rombel_id", $rombelIds)
                ->orderBy("updated_at", "desc")
                ->get();
        }

        return view("pendidik.santri", compact("rows"), [
            "title" => "Semua Santri",
        ]);
    }

    public function absenSantri(Request $request)
    {
        $user = Auth::guard("pendidik")->user();

        // Dapatkan ID rombel yang diajar oleh pendidik
        $rombelIds = Rombel::where("nip", $user->nip)->pluck("id")->toArray();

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

        // Query data santri dengan absensi hanya untuk rombel pendidik
        $rows = Santri::where("santris.nspq", $user->nspq)
            ->whereIn("santris.rombel_id", $rombelIds) // Filter berdasarkan rombel pendidik
            ->leftJoin("absen_santris", function ($join) use (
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
                "santris.rombel_id", // Tambahkan rombel_id untuk keperluan debugging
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

        return view("pendidik.absen-santri", [
            // Ubah nama view jika perlu
            "rows" => $rows,
            "sesis" => $sesis,
            "sesiCek" => $sesiCek,
            "title" => "Absen Santri", // Ubah judul
            "searchParams" => $searchParams,
        ]);
    }

    public function absenSantriHistory(Request $request)
    {
        $user = Auth::guard("pendidik")->user();

        // Dapatkan ID rombel yang diajar oleh pendidik
        $rombelIds = Rombel::where("nip", $user->nip)->pluck("id")->toArray();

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

        // Query data santri dengan absensi hanya untuk rombel pendidik
        $rows = Santri::where("santris.nspq", $user->nspq)
            ->whereIn("santris.rombel_id", $rombelIds) // Filter berdasarkan rombel pendidik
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
                "santris.rombel_id", // Tambahkan rombel_id untuk keperluan debugging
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

        return view("pendidik.absen-santri-history", [
            // Ubah nama view jika perlu
            "rows" => $rows,
            "sesis" => $sesis,
            "sesiCek" => $sesiCek,
            "title" => "Absen Santri", // Ubah judul
            "searchParams" => $searchParams,
        ]);
    }

    public function absenSantriStore(Request $request)
    {
        $request->validate([
            "santri_id" => "required|exists:santris,id", // Ubah field
            "jenis" => "required|in:masuk,sakit,izin",
            "tanggal_absensi" => "required|date",
            "sesi_id" => "required|exists:sesi_pembelajarans,id",
        ]);

        DB::beginTransaction();
        try {
            $santri = Santri::findOrFail($request->santri_id); // Ubah variabel
            $tanggal = $request->tanggal_absensi;
            $sesiId = $request->sesi_id;
            $jenis = $request->jenis;

            // Cek apakah sudah ada data absen untuk sesi ini
            $existingAbsen = AbsenSantri::where("nis", $santri->nis) // Ubah kolom
                ->where("tanggal_absen", $tanggal)
                ->where("sesi_pembelajaran_id", $sesiId)
                ->first();

            if ($existingAbsen) {
                return response()->json(
                    [
                        "success" => false,
                        "message" =>
                            "Santri sudah melakukan absen untuk sesi ini", // Ubah pesan
                    ],
                    400,
                );
            }

            // Ambil periode dan semester aktif
            $periode = Periode::where("status", "on-going")->first();
            $semester = Semester::where("status", "on-going")->first();

            if (!$periode || !$semester) {
                return response()->json(
                    [
                        "success" => false,
                        "message" =>
                            "Periode atau semester aktif tidak ditemukan",
                    ],
                    400,
                );
            }

            // Buat data absen baru
            $absenData = [
                "nis" => $santri->nis, // Ubah kolom
                "nspq" => $santri->nspq,
                "tanggal_absen" => $tanggal,
                "sesi_pembelajaran_id" => $sesiId,
                "periode_id" => $periode->id,
                "semester_id" => $semester->id,
            ];

            // Tambahkan data sesuai jenis absen
            if ($jenis === "masuk") {
                $absenData["absen_masuk"] = now();
                $absenData["status"] = "h"; // Hadir
            } else {
                $absenData["status"] = $jenis === "sakit" ? "s" : "i"; // Sakit atau Izin
            }

            AbsenSantri::create($absenData);

            DB::commit();

            return back()->with(
                "success",
                "Santri <strong>" . // Ubah pesan
                    $santri->nama_santri . // Ubah kolom
                    "</strong> telah berhasil absen status <strong>" .
                    $jenis .
                    "</strong> Pada: " .
                    $tanggal .
                    ".",
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with("danger", "Absen masuk gagal.");
        }
    }

    public function absenSantriUpdate(Request $request, $id)
    {
        $request->validate([
            "jenis" => "required|in:pulang",
        ]);

        DB::beginTransaction();
        try {
            $absen = AbsenSantri::findOrFail($id);

            // Validasi: hanya bisa absen pulang jika sudah absen masuk
            if (!$absen->absen_masuk) {
                return response()->json(
                    [
                        "success" => false,
                        "message" => "Belum melakukan absen masuk",
                    ],
                    400,
                );
            }

            // Validasi: tidak boleh absen pulang dua kali
            if ($absen->absen_pulang) {
                return response()->json(
                    [
                        "success" => false,
                        "message" => "Sudah melakukan absen pulang",
                    ],
                    400,
                );
            }

            $absen->update([
                "absen_pulang" => now(),
            ]);

            DB::commit();

            return back()->with("success", "Absen pulang berhasil.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with("danger", "Absen masuk gagal.");
        }
    }

    public function absenSantriDestroy($id)
    {
        DB::beginTransaction();
        try {
            $absen = AbsenSantri::findOrFail($id);

            // Validasi bahwa hanya admin dari nspq yang sama yang bisa menghapus
            if ($absen->nspq !== Auth::user()->nspq) {
                return response()->json(
                    [
                        "success" => false,
                        "message" =>
                            "Anda tidak memiliki izin untuk menghapus data ini",
                    ],
                    403,
                );
            }

            $absen->delete();

            DB::commit();

            return back()->with("success", "Absen berhasil dihapus.");
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(
                [
                    "success" => false,
                    "message" => "Terjadi kesalahan: " . $e->getMessage(),
                ],
                500,
            );
        }
    }
}
