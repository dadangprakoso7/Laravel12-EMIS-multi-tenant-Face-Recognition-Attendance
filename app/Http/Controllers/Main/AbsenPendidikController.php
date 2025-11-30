<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\AbsenPendidik;
use App\Models\User;
use App\Models\Periode;
use App\Models\Rombel;
use App\Models\Pendidik;
use App\Models\Semester;
use App\Models\SesiPembelajaran;
use Illuminate\Support\Facades\DB;

use App\Helpers\Whatsapp;

use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth; // <-- Penting: Impor Facade Auth

class AbsenPendidikController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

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

        // Query data pendidik dengan absensi
        $rows = Pendidik::where("pendidiks.nspq", $user->nspq)
            ->leftJoin("absen_pendidiks", function ($join) use (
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

        return view("user.admin.absen-pendidik", [
            "rows" => $rows,
            "sesis" => $sesis,
            "sesiCek" => $sesiCek,
            "title" => "Absen Pendidik",
            "searchParams" => $searchParams,
        ]);
    }

    public function history(Request $request)
    {
        $user = Auth::user();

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

        // Query data pendidik dengan absensi
        $rows = Pendidik::where("pendidiks.nspq", $user->nspq)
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

        return view("user.admin.absen-pendidik-history", [
            "rows" => $rows,
            "sesis" => $sesis,
            "sesiCek" => $sesiCek,
            "title" => "Absen Pendidik",
            "searchParams" => $searchParams,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            "pendidik_id" => "required|exists:pendidiks,id",
            "jenis" => "required|in:masuk,sakit,izin",
            "tanggal_absensi" => "required|date",
            "sesi_id" => "required|exists:sesi_pembelajarans,id",
        ]);

        DB::beginTransaction();
        try {
            $pendidik = Pendidik::findOrFail($request->pendidik_id);
            $tanggal = $request->tanggal_absensi;
            $sesiId = $request->sesi_id;
            $jenis = $request->jenis;

            // Cek apakah sudah ada data absen untuk sesi ini
            $existingAbsen = AbsenPendidik::where("nip", $pendidik->nip)
                ->where("tanggal_absen", $tanggal)
                ->where("sesi_pembelajaran_id", $sesiId)
                ->first();

            if ($existingAbsen) {
                return response()->json(
                    [
                        "success" => false,
                        "message" =>
                            "Pendidik sudah melakukan absen untuk sesi ini",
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
                "nip" => $pendidik->nip,
                "nspq" => $pendidik->nspq,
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

            AbsenPendidik::create($absenData);

            DB::commit();

            // Format pesan
            $targetPhone = $pendidik->telepon_pendidik; // pastikan field `phone` ada di tabel users
            $message =
                "Pendidik *{$pendidik->nama_pendidik}* telah *melakukan absen *{$jenis}* pada " .
                now()->format("Y-m-d H:i");

            Whatsapp::send($targetPhone, $message);

            return back()->with(
                "success",
                "Pendidik <strong>" .
                    $pendidik->nama_pendidik .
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

    public function update(Request $request, $id)
    {
        $request->validate([
            "jenis" => "required|in:pulang",
        ]);

        DB::beginTransaction();
        try {
            $absen = AbsenPendidik::findOrFail($id);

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

            // Format pesan
            $pendidik = Pendidik::where("nip", $absen->nip)->first();
            $targetPhone = $pendidik->telepon_pendidik; // pastikan field `phone` ada di tabel users
            $message =
                "Pendidik *{$pendidik->nama_pendidik}* telah *melakukan absen *{$jenis}* pada " .
                now()->format("Y-m-d H:i");

            Whatsapp::send($targetPhone, $message);

            return back()->with("success", "Absen pulang berhasil.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with("danger", "Absen masuk gagal.");
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $absen = AbsenPendidik::findOrFail($id);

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
