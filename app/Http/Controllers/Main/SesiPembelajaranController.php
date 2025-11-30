<?php

namespace App\Http\Controllers\Main;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- Penting: Impor Facade Auth
// use App\Models\Kurikulum;
use App\Models\SesiPembelajaran;

class SesiPembelajaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $userL = Auth::user();
        if ($userL && $userL->role === "admin") {
            $rows = SesiPembelajaran::orderBy("updated_at", "desc")->get();
        } else {
            $rows = SesiPembelajaran::where("nspq", $userL->nspq)
                ->orderBy("updated_at", "desc")
                ->get();
        }
        return view("user/admin/sesiPembelajaran", compact("rows"), [
            "title" => "Semua Sesi",
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("user/admin/sesiPembelajaran-create", [
            "title" => "Semua Pendidiks",
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            "nama_sesi" => "required|string",
            "jam_mulai" => "required|string",
            "jam_selesai" => "required|string",
        ]);

        try {
            $userL = Auth::user();

            $sesiPembelajaran = SesiPembelajaran::create([
                "nama_sesi" => $validated["nama_sesi"],
                "jam_mulai" => $validated["jam_mulai"],
                "jam_selesai" => $validated["jam_selesai"],
                "status" => "active",
                "nspq" => $userL->nspq,
            ]);

            return redirect()
                ->route("admin.sesiPembelajaran")
                ->with(
                    "success",
                    "sesi pembelajaran <strong>" .
                        $sesiPembelajaran["nama_sesi"] .
                        "</strong>berhasil ditambahkan.",
                );
        } catch (\Exception $e) {
            return back()
                ->with(
                    "danger",
                    "Gagal menambahkan sesi pembelajaran: " . $e->getMessage(),
                )
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $row = SesiPembelajaran::where("id", $id)->get();
        if ($row->isEmpty()) {
            return redirect()
                ->route("admin.sesi")
                ->with("danger", "sesi pembelajaran tidak ditemukan");
        }

        $userL = Auth::user();
        if ($userL->role !== "admin" && $row[0]->nspq !== $userL->nspq) {
            return redirect()
                ->route("admin.sesiPembelajaran")
                ->with("danger", "Anda tidak memiliki akses ke data ini");
        }

        return view("user/admin/sesiPembelajaran-detail", compact("row"), [
            "title" => "",
        ]);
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
    public function update(Request $request, string $id)
    {
        // Validasi data input
        $validated = $request->validate([
            "nama_sesi" => "required|string",
            "jam_mulai" => "required|string|",
            "jam_selesai" => "",
        ]);

        try {
            // Update data user berdasarkan ID
            SesiPembelajaran::where("id", $id)->update($validated);

            return redirect()
                ->route("admin.sesiPembelajaran")
                ->with(
                    "success",
                    "Data sesi pembelajaran <strong>" .
                        $validated["nama_sesi"] .
                        "</strong> berhasil diperbarui.",
                );
        } catch (\Exception $e) {
            return redirect()
                ->route("admin.sesiPembelajaran")
                ->with(
                    "error",
                    "Gagal memperbarui data sesi pembelajaran: " .
                        $e->getMessage(),
                );
        }
    }

    public function statusUpdate(Request $request, string $id)
    {
        try {
            $sesiPembelajaran = SesiPembelajaran::findOrFail($id);
            $status = $request->input("status");

            if ($status === "active" or $status === "inactive") {
                $sesiPembelajaran->status = $status;
                $sesiPembelajaran->save();
                return redirect()
                    ->route("admin.sesiPembelajaran")
                    ->with(
                        "success",
                        "Status <strong>" .
                            $sesiPembelajaran->nama_sesi .
                            "</strong> berhasil diperbarui menjadi <b>" .
                            $status .
                            "</b>.",
                    );
            } else {
                return redirect()
                    ->route("admin.sesiPembelajaran")
                    ->with("error", "Status tidak dikenali");
            }
        } catch (\Exception $e) {
            return redirect()
                ->route("admin.sesiPembelajaran")
                ->with("danger", "Terjadi kesalahan: " . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            // 1. Cari lembaga berdasarkan ID
            $sesiPembelajaran = SesiPembelajaran::find($id);

            if (!$sesiPembelajaran) {
                return redirect()
                    ->route("admin.sesiPembelajaran")
                    ->with("error", "Sesi Pembelajaran tidak ditemukan.");
            }

            // 3. Simpan nama lembaga sebelum dihapus
            $sesiPembelajaranName = $sesiPembelajaran->nama_sesi;

            // 4. Lakukan penghapusan data
            $sesiPembelajaran->delete();

            // 5. Redirect dengan pesan sukses yang menyertakan nama lembaga
            return redirect()
                ->route("admin.sesiPembelajaran")
                ->with(
                    "success",
                    "sesi Pembelajaran <strong>" .
                        $sesiPembelajaranName .
                        "</strong> berhasil dihapus.",
                );
        } catch (\Exception $e) {
            // Jika terjadi error, kembali dengan pesan error
            return redirect()
                ->route("admin.sesiPembelajaran")
                ->with("error", "Gagal menghapus Data: " . $e->getMessage());
        }
    }
}
