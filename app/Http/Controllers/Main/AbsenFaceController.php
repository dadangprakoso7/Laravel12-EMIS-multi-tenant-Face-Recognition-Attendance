<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pendidik;
use App\Models\Santri;
use App\Models\AbsenPendidik;
use App\Models\AbsenSantri;
use App\Models\SesiPembelajaran;
use Illuminate\Support\Facades\Auth;
use App\Helpers\Whatsapp;
use Carbon\Carbon;

class AbsenFaceController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $currentSesi = $this->getCurrentSession($user->nspq);

        // Hitung statistik absen hari ini
        $pendidikAbsenCount = 0;
        $santriAbsenCount = 0;

        if ($currentSesi) {
            $pendidikAbsenCount = AbsenPendidik::where("nspq", $user->nspq)
                ->where("tanggal_absen", now()->format("Y-m-d"))
                ->where("sesi_pembelajaran_id", $currentSesi->id)
                ->count();

            $santriAbsenCount = AbsenSantri::where("nspq", $user->nspq)
                ->where("tanggal_absen", now()->format("Y-m-d"))
                ->where("sesi_pembelajaran_id", $currentSesi->id)
                ->count();
        }

        return view("user.admin.absen-face", [
            "title" => "Absensi Face Recognition",
            "currentSesi" => $currentSesi,
            "pendidikAbsenCount" => $pendidikAbsenCount,
            "santriAbsenCount" => $santriAbsenCount,
        ]);
    }

    private function getCurrentSession($nspq)
    {
        $now = now();
        return SesiPembelajaran::where("nspq", $nspq)
            ->whereTime("jam_mulai", "<=", $now->format("H:i:s"))
            ->whereTime("jam_selesai", ">=", $now->format("H:i:s"))
            ->first();
    }

    public function getFaceDescriptors()
    {
        $user = Auth::user();

        // Ambil data pendidik
        $pendidiks = Pendidik::where("nspq", $user->nspq)
            ->whereNotNull("descriptor")
            ->get([
                "nip as identifier",
                "descriptor",
                "nama_pendidik as nama",
                \DB::raw("'pendidik' as role"),
            ]);

        // Ambil data santri
        $santris = Santri::where("nspq", $user->nspq)
            ->whereNotNull("descriptor")
            ->get([
                "nis as identifier",
                "descriptor",
                "nama_santri as nama",
                \DB::raw("'santri' as role"),
            ]);

        // Gabungkan data
        $data = $pendidiks->concat($santris);

        return response()->json($data);
    }

    public function doAbsen(Request $request)
    {
        try {
            $request->validate([
                "identifier" => "required",
                "role" => "required|in:pendidik,santri",
                "tanggal_absensi" => "required|date",
                "sesi_pembelajaran_id" =>
                    "required|exists:sesi_pembelajarans,id",
            ]);

            $identifier = $request->identifier;
            $role = $request->role;
            $tanggal = $request->tanggal_absensi;
            $sesiId = $request->sesi_pembelajaran_id;

            $user = Auth::user();

            if (!$user) {
                return response()->json(
                    [
                        "success" => false,
                        "message" => "User tidak terautentikasi",
                    ],
                    401,
                );
            }

            // Tentukan model dan kolom identifier berdasarkan role
            if ($role === "pendidik") {
                $model = Pendidik::class;
                $absenModel = AbsenPendidik::class;
                $identifierColumn = "nip";
                $namaColumn = "nama_pendidik";
                $teleponColumn = "telepon_pendidik";
            } else {
                $model = Santri::class;
                $absenModel = AbsenSantri::class;
                $identifierColumn = "nis";
                $namaColumn = "nama_santri";
                $teleponColumn = "telepon_santri";
            }

            // Cari data pendidik/santri
            $person = $model
                ::where($identifierColumn, $identifier)
                ->where("nspq", $user->nspq)
                ->first();

            if (!$person) {
                return response()->json(
                    [
                        "success" => false,
                        "message" =>
                            ucfirst($role) .
                            " dengan ID {$identifier} tidak ditemukan",
                    ],
                    404,
                );
            }

            $now = now();
            $sesi = SesiPembelajaran::find($sesiId);
            if (!$sesi) {
                return response()->json(
                    [
                        "success" => false,
                        "message" => "Sesi pembelajaran tidak ditemukan",
                    ],
                    404,
                );
            }

            // Cek apakah sekarang dalam rentang waktu sesi
            $jamMulai = Carbon::parse($sesi->jam_mulai);
            $jamSelesai = Carbon::parse($sesi->jam_selesai);
            $nowTime = $now->format("H:i:s");

            if (
                $nowTime < $jamMulai->format("H:i:s") ||
                $nowTime > $jamSelesai->format("H:i:s")
            ) {
                $currentTime = $now->format("H:i");
                $sessionTime =
                    $jamMulai->format("H:i") .
                    " - " .
                    $jamSelesai->format("H:i");

                return response()->json(
                    [
                        "success" => false,
                        "message" => "Di luar waktu sesi. Waktu saat ini: {$currentTime}, Waktu sesi: {$sessionTime}",
                    ],
                    403,
                );
            }

            // Cek periode dan semester aktif
            $periode = \App\Models\Periode::where(
                "status",
                "on-going",
            )->first();
            if (!$periode) {
                return response()->json(
                    [
                        "success" => false,
                        "message" => "Tidak ada periode pembelajaran aktif",
                    ],
                    403,
                );
            }

            $semester = \App\Models\Semester::where(
                "status",
                "on-going",
            )->first();
            if (!$semester) {
                return response()->json(
                    [
                        "success" => false,
                        "message" => "Tidak ada semester aktif",
                    ],
                    403,
                );
            }

            // Cek apakah sudah ada absen untuk tanggal dan sesi ini
            $absen = $absenModel
                ::where($identifierColumn, $identifier)
                ->where("tanggal_absen", $tanggal)
                ->where("sesi_pembelajaran_id", $sesiId)
                ->first();

            $waktu = now();
            $nama = $person->{$namaColumn};
            $namaSesi = $sesi->nama_sesi;

            if (!$absen) {
                // Absen masuk
                $absen = $absenModel::create([
                    $identifierColumn => $identifier,
                    "tanggal_absen" => $tanggal,
                    "absen_masuk" => $waktu,
                    "sesi_pembelajaran_id" => $sesiId,
                    "periode_id" => $periode->id,
                    "nspq" => $user->nspq,
                    "semester_id" => $semester->id,
                    "status" => "h",
                ]);

                $jenis = "Masuk";

                // Kirim notifikasi WhatsApp (dalam try-catch terpisah agar tidak mengganggu response)
                try {
                    $targetPhone = $person->{$teleponColumn};
                    if ($targetPhone) {
                        $message =
                            ucfirst($role) .
                            " *{$nama}* telah *melakukan absen {$jenis}* pada " .
                            $waktu->format("Y-m-d H:i");
                        Whatsapp::send($targetPhone, $message);
                    }
                } catch (\Exception $waError) {
                    \Log::warning(
                        "WhatsApp notification failed: " .
                            $waError->getMessage(),
                    );
                }

                return response()->json(
                    [
                        "success" => true,
                        "identifier" => $identifier,
                        "nama" => $nama,
                        "role" => $role,
                        "waktu" => $waktu->toDateTimeString(),
                        "jenis_absen" => $jenis,
                        "sesi_nama" => $namaSesi,
                        "message" => "Absen masuk berhasil dicatat",
                    ],
                    200,
                );
            } elseif (!$absen->absen_pulang) {
                // Absen pulang
                // Validasi: minimal 15 menit sebelum jam selesai
                $batasPulang = $jamSelesai->copy()->subMinutes(15);
                $nowCarbon = Carbon::now();

                if ($nowCarbon->lt($batasPulang)) {
                    $timeLeft = $batasPulang->diffInMinutes($nowCarbon);
                    return response()->json(
                        [
                            "success" => false,
                            "message" => "Absen pulang dapat dilakukan {$timeLeft} menit lagi (minimal 15 menit sebelum sesi selesai)",
                        ],
                        403,
                    );
                }

                $absen->absen_pulang = $waktu;
                $absen->save();

                $jenis = "Pulang";

                // Kirim notifikasi WhatsApp
                try {
                    $targetPhone = $person->{$teleponColumn};
                    if ($targetPhone) {
                        $message =
                            ucfirst($role) .
                            " *{$nama}* telah *melakukan absen {$jenis}* pada " .
                            $waktu->format("Y-m-d H:i");
                        Whatsapp::send($targetPhone, $message);
                    }
                } catch (\Exception $waError) {
                    \Log::warning(
                        "WhatsApp notification failed: " .
                            $waError->getMessage(),
                    );
                }

                return response()->json(
                    [
                        "success" => true,
                        "identifier" => $identifier,
                        "nama" => $nama,
                        "role" => $role,
                        "waktu" => $waktu->toDateTimeString(),
                        "jenis_absen" => $jenis,
                        "sesi_nama" => $namaSesi,
                        "message" => "Absen pulang berhasil dicatat",
                    ],
                    200,
                );
            } else {
                // Sudah absen masuk dan pulang
                $masukTime = Carbon::parse($absen->absen_masuk)->format("H:i");
                $pulangTime = Carbon::parse($absen->absen_pulang)->format(
                    "H:i",
                );

                return response()->json(
                    [
                        "success" => false,
                        "message" => "Sudah melakukan absen masuk ({$masukTime}) dan pulang ({$pulangTime}) pada sesi ini",
                    ],
                    200,
                );
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(
                [
                    "success" => false,
                    "message" =>
                        "Data tidak valid: " .
                        implode(", ", $e->validator->errors()->all()),
                ],
                422,
            );
        } catch (\Exception $e) {
            \Log::error("ERROR DI ABSEN:", [
                "message" => $e->getMessage(),
                "line" => $e->getLine(),
                "file" => $e->getFile(),
                "request_data" => $request->all(),
                "user_id" => Auth::id(),
                "trace" => $e->getTraceAsString(),
            ]);

            return response()->json(
                [
                    "success" => false,
                    "message" =>
                        "Terjadi kesalahan sistem. Silakan coba lagi atau hubungi administrator.",
                    "error_code" => "SERVER_ERROR_" . time(),
                ],
                500,
            );
        }
    }
}
