<?php

namespace App\Http\Controllers\Main;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- Penting: Impor Facade Auth
// use App\Models\Kurikulum;
use App\Models\SesiPembelajaran;
use App\Models\Rombel;
use App\Models\Pendidik;

use App\Models\Kurikulum;

class RombelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $userL = Auth::user();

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
            $rows = $query->where("rombels.nspq", $userL->nspq)->get();
        }

        return view("user/admin/rombel", compact("rows"), [
            "title" => "Semua rombel",
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $userL = Auth::user();
        if ($userL && $userL->role === "admin") {
            $pendidiks = Pendidik::orderBy("updated_at", "desc")->get();
            $sesis = SesiPembelajaran::orderBy("updated_at", "desc")->get();
            $kurikulums = Kurikulum::orderBy("updated_at", "desc")->get();
        } else {
            $pendidiks = Pendidik::where("nspq", $userL->nspq)
                ->orderBy("updated_at", "desc")
                ->get();
            $sesis = SesiPembelajaran::where("nspq", $userL->nspq)
                ->orderBy("updated_at", "desc")
                ->get();
            $kurikulums = Kurikulum::orderBy("updated_at", "desc")->get();
        }
        return view(
            "user/admin/rombel-create",
            compact("pendidiks", "sesis", "kurikulums"),
            [
                "title" => "Semua rombel",
            ],
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            "nama_rombel" => "required|string",
            "nip" => "required|string",
            "sesi_pembelajaran_id" => "required|string",
            "kurikulum_id" => "required|string",
            "deskripsi" => "",
            "status" => "required",
        ]);

        try {
            $userL = Auth::user();

            $rombel = Rombel::create([
                "nama_rombel" => $validated["nama_rombel"],
                "nip" => $validated["nip"],
                "sesi_pembelajaran_id" => $validated["sesi_pembelajaran_id"],
                "kurikulum_id" => $validated["kurikulum_id"],
                "deskripsi" => $validated["deskripsi"],
                "status" => $validated["status"],
                "nspq" => $userL->nspq,
            ]);

            return redirect()
                ->route("admin.rombel")
                ->with(
                    "success",
                    "sesi pembelajaran <strong>" .
                        $rombel["nama_rombel"] .
                        "</strong>berhasil ditambahkan.",
                );
        } catch (\Exception $e) {
            return back()
                ->with(
                    "danger",
                    "Gagal menambahkan rombel: " . $e->getMessage(),
                )
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $row = Rombel::where("id", $id)->get();
        if ($row->isEmpty()) {
            return redirect()
                ->route("admin.rombel")
                ->with("danger", "sesi pembelajaran tidak ditemukan");
        }

        $userL = Auth::user();
        if ($userL->role !== "admin" && $row[0]->nspq !== $userL->nspq) {
            return redirect()
                ->route("admin.rombel")
                ->with("danger", "Anda tidak memiliki akses ke data ini");
        }
        if ($userL && $userL->role === "admin") {
            $pendidiks = Pendidik::orderBy("updated_at", "desc")->get();
            $sesis = SesiPembelajaran::orderBy("updated_at", "desc")->get();
            $kurikulums = Kurikulum::orderBy("updated_at", "desc")->get();
        } else {
            $pendidiks = Pendidik::where("nspq", $userL->nspq)
                ->orderBy("updated_at", "desc")
                ->get();
            $sesis = SesiPembelajaran::where("nspq", $userL->nspq)
                ->orderBy("updated_at", "desc")
                ->get();
            $kurikulums = Kurikulum::orderBy("updated_at", "desc")->get();
        }

        return view(
            "user/admin/rombel-detail",
            compact("row", "pendidiks", "sesis", "kurikulums"),
            [
                "title" => "",
            ],
        );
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
            "nama_rombel" => "required|string",
            "nip" => "required|string",
            "sesi_pembelajaran_id" => "required|string",
            "kurikulum_id" => "required|string",
            "deskripsi" => "",
            "status" => "required",
        ]);

        try {
            // Update data user berdasarkan ID
            Rombel::where("id", $id)->update($validated);

            return redirect()
                ->route("admin.rombel")
                ->with(
                    "success",
                    "Data sesi pembelajaran <strong>" .
                        $validated["nama_rombel"] .
                        "</strong> berhasil diperbarui.",
                );
        } catch (\Exception $e) {
            return redirect()
                ->route("admin.rombel")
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
            $sesiPembelajaran = Rombel::findOrFail($id);
            $status = $request->input("status");

            if ($status === "active" or $status === "inactive") {
                $sesiPembelajaran->status = $status;
                $sesiPembelajaran->save();
                return redirect()
                    ->route("admin.rombel")
                    ->with(
                        "success",
                        "Status <strong>" .
                            $sesiPembelajaran->nama_rombel .
                            "</strong> berhasil diperbarui menjadi <b>" .
                            $status .
                            "</b>.",
                    );
            } else {
                return redirect()
                    ->route("admin.rombel")
                    ->with("error", "Status tidak dikenali");
            }
        } catch (\Exception $e) {
            return redirect()
                ->route("admin.rombel")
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
            $sesiPembelajaran = Rombel::find($id);

            if (!$sesiPembelajaran) {
                return redirect()
                    ->route("admin.rombel")
                    ->with("error", "Sesi Pembelajaran tidak ditemukan.");
            }

            // 3. Simpan nama lembaga sebelum dihapus
            $sesiPembelajaranName = $sesiPembelajaran->nama_rombel;

            // 4. Lakukan penghapusan data
            $sesiPembelajaran->delete();

            // 5. Redirect dengan pesan sukses yang menyertakan nama lembaga
            return redirect()
                ->route("admin.rombel")
                ->with(
                    "success",
                    "sesi Pembelajaran <strong>" .
                        $sesiPembelajaranName .
                        "</strong> berhasil dihapus.",
                );
        } catch (\Exception $e) {
            // Jika terjadi error, kembali dengan pesan error
            return redirect()
                ->route("admin.rombel")
                ->with("error", "Gagal menghapus Data: " . $e->getMessage());
        }
    }
}
