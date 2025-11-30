<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Keuangan;
use App\Models\Periode;
use App\Models\Gaji;
use App\Models\Pendidik;

use App\Helpers\Whatsapp;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth; // <-- Penting: Impor Facade Auth

use Maatwebsite\Excel\Facades\Excel; // ⬅ WAJIB!
use App\Exports\GajiExport;

class GajiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $userL = Auth::user();
        $rows = DB::table("gajis")
            ->join("pendidiks", "gajis.nip", "=", "pendidiks.nip")
            ->join("periodes", "gajis.periode_id", "=", "periodes.id")
            ->select(
                "gajis.*",
                "pendidiks.nama_pendidik",
                "periodes.bulan",
                "periodes.tahun",
            )
            ->where("gajis.nspq", $userL->nspq)
            ->get();

        // $pendidiks = Pendidik::get();
        $periodes = Periode::get();

        // return view(
        //     "user.admin.gaji",
        //     compact("rows", "pendidiks", "periodes"),
        // );
        return view("user.admin.gaji", compact("rows", "periodes"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $userL = Auth::user();

        $pendidiks = Pendidik::where("nspq", $userL->nspq)->get();
        $periodes = Periode::get();

        return view("user.admin.gaji-create", compact("pendidiks", "periodes"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            "nip" => "required|exists:pendidiks,nip",
            "periode_id" => "required|exists:periodes,id",
            "bonus" => "nullable|numeric|min:0",
        ]);

        $userL = Auth::user();

        try {
            // Cek apakah pendidik sudah menerima gaji di periode ini
            $existingGaji = DB::table("gajis")
                ->where("nip", $validated["nip"])
                ->where("periode_id", $validated["periode_id"])
                ->exists();

            if ($existingGaji) {
                return back()
                    ->with(
                        "danger",
                        "Pendidik sudah menerima gaji untuk periode ini",
                    )
                    ->withInput();
            }

            // Ambil data pendidik
            $pendidik = DB::table("pendidiks")
                ->where("nip", $validated["nip"])
                ->first();

            if (!$pendidik) {
                return back()
                    ->with("danger", "Data pendidik tidak ditemukan")
                    ->withInput();
            }

            $targetPhone = $pendidik->telepon_pendidik; // pastikan field `phone` ada di tabel users
            $message =
                "Pendidik *{$pendidik->nama_pendidik}* telah *menerima Gaji pada " .
                now()->format("Y-m-d H:i");

            Whatsapp::send($targetPhone, $message);

            // Ambil data periode untuk deskripsi
            $periode = DB::table("periodes")
                ->where("id", $validated["periode_id"])
                ->first();

            // Hitung total absensi
            $totalAbsensi = DB::table("absen_pendidiks")
                ->where("nip", $validated["nip"])
                ->where("periode_id", $validated["periode_id"])
                ->count();

            // Hitung komponen gaji
            $bisaroh = $pendidik->upah_harian * $totalAbsensi;
            $total =
                $bisaroh +
                $pendidik->tunjangan_jabatan +
                ($validated["bonus"] ?? 0);

            DB::beginTransaction();

            // Simpan data gaji
            $gajiId = DB::table("gajis")->insertGetId([
                "nip" => $validated["nip"],
                "periode_id" => $validated["periode_id"],
                "tanggal_gaji" => now()->format("Y-m-d"),
                "total_absensi" => $totalAbsensi,
                "upah_harian" => $pendidik->upah_harian,
                "jabatan" => $pendidik->jabatan,
                "tunjangan_jabatan" => $pendidik->tunjangan_jabatan,
                "bisaroh" => $bisaroh,
                "bonus" => $validated["bonus"] ?? 0,
                "total" => $total,
                "nspq" => $userL->nspq,
                "status" => "on-process",
                "created_at" => now(),
                "updated_at" => now(),
            ]);

            // Buat deskripsi untuk keuangan
            $deskripsi = "Gaji {$pendidik->nama_pendidik} bulan {$periode->bulan} {$periode->tahun}";

            // Simpan data keuangan
            DB::table("keuangans")->insert([
                "tanggal_transaksi" => now()->format("Y-m-d"),
                "pengeluaran" => $total,
                "jenis_transaksi" => "gaji",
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
                ->route("admin.gaji")
                ->with("success", "Data gaji berhasil ditambahkan");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->with(
                    "danger",
                    "Gagal menambahkan data gaji: " . $e->getMessage(),
                )
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id) {}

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
    public function update(Request $request, string $id)
    {
        // Validasi data input
        $validated = $request->validate([
            "nama_kurikulum" =>
                "required|string|unique:kurikulums,nama_kurikulum," . $id,
            "deskripsi" => "required|string",
        ]);

        try {
            // Update data user berdasarkan ID
            Keuangan::where("id", $id)->update($validated);

            return redirect()
                ->route("admin.kurikulum")
                ->with("success", "Data kurikulum berhasil diperbarui.");
        } catch (\Exception $e) {
            return redirect()
                ->route("admin.kurikulum")
                ->with(
                    "error",
                    "Gagal memperbarui data kurikulum: " . $e->getMessage(),
                );
        }
    }

    public function statusUpdate(Request $request, string $id)
    {
        try {
            $user = Keuangan::findOrFail($id);
            $status = $request->input("status");

            if ($status === "permanent_delete") {
                $user->delete(); // hard delete
                return redirect()
                    ->route("admin.kurikulum")
                    ->with("success", "kurikulum berhasil dihapus permanen");
            } elseif ($status === "useable") {
                $user->status = "useable";
                $user->save();
                return redirect()
                    ->route("admin.kurikulum")
                    ->with(
                        "success",
                        "Status kurikulum berhasil diperbarui menjadi verified",
                    );
            } else {
                return redirect()
                    ->route("admin.kurikulum")
                    ->with("error", "Status tidak dikenali");
            }
        } catch (\Exception $e) {
            return redirect()
                ->route("admin.kurikulum")
                ->with("error", "Terjadi kesalahan: " . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::beginTransaction();

        try {
            // 1. Hapus data keuangan terkait gaji ini
            DB::table("keuangans")
                ->where("jenis_transaksi", "gaji")
                ->where("kode_transaksi", $id)
                ->delete();

            // 2. Hapus data gaji
            DB::table("gajis")->where("id", $id)->delete();

            DB::commit();

            return redirect()
                ->route("admin.gaji")
                ->with("success", "Data gaji berhasil dihapus");
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->route("admin.gaji")
                ->with(
                    "danger",
                    "Gagal menghapus data gaji: " . $e->getMessage(),
                );
        }
    }

    public function exportGaji(Request $request)
    {
        $periode = Periode::find($request->periode_id);

        $filename =
            "data_gaji_" .
            strtolower($periode->bulan) .
            "_" .
            $periode->tahun .
            ".xlsx";

        return Excel::download(new GajiExport($request->periode_id), $filename);
    }
}
