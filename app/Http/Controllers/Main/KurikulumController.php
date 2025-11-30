<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kurikulum;
use Illuminate\Support\Facades\Storage;

class KurikulumController extends Controller
{
    public function index()
    {
        $rows = Kurikulum::orderBy("updated_at", "desc")->paginate(10);
        return view("user/admin/kurikulum", compact("rows"), [
            "title" => "Semua Kurikulum",
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("user/admin/kurikulum-create", [
            "title" => "Semua Lembaga Pendidikan",
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            "nama_kurikulum" => "required|unique:kurikulums,nama_kurikulum",
            "deskripsi" => "required|string|",
            "status" => "required|string|",
        ]);

        try {
            $kurikulum = Kurikulum::create([
                "nama_kurikulum" => $validated["nama_kurikulum"],
                "deskripsi" => $validated["deskripsi"],
                "status" => $validated["status"],
            ]);

            return redirect()
                ->route("admin.kurikulum")
                ->with(
                    "success",
                    "Lembaga <strong>" .
                        $validated["nama_kurikulum"] .
                        "</strong> berhasil ditambahkan",
                );
        } catch (\Exception $e) {
            return back()
                ->with(
                    "danger",
                    "Gagal menambahkan kurikulum: " . $e->getMessage(),
                )
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $kurikulum = Kurikulum::where("id", $id)->get();
        if ($kurikulum->isEmpty()) {
            return redirect()
                ->route("admin.kurikulum")
                ->with("danger", "kurikulum tidak ditemukan");
        }
        return view("user/admin/kurikulum-detail", compact("kurikulum"), [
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
            "nama_kurikulum" =>
                "required|string|unique:kurikulums,nama_kurikulum," . $id,
            "deskripsi" => "required|string",
            "status" => "required|string|",
        ]);

        try {
            // Update data user berdasarkan ID
            Kurikulum::where("id", $id)->update($validated);

            return redirect()
                ->route("admin.kurikulum")
                ->with(
                    "success",
                    "Data Kurikulum <strong>" .
                        $validated["nama_kurikulum"] .
                        "</strong> berhasil diperbarui.",
                );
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
            $kurikulum = Kurikulum::findOrFail($id);
            $status = $request->input("status");

            if ($status === "active" or $status === "inactive") {
                $kurikulum->status = $status;
                $kurikulum->save();
                return redirect()
                    ->route("admin.kurikulum")
                    ->with(
                        "success",
                        "Status <strong>" .
                            $kurikulum->nama_kurikulum .
                            "</strong> berhasil diperbarui menjadi <b>" .
                            $status .
                            "</b>.",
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
        try {
            // 1. Cari lembaga berdasarkan ID
            $kurikulum = Kurikulum::find($id);

            // 2. Periksa apakah lembaga ditemukan
            if (!$kurikulum) {
                return redirect()
                    ->route("admin.kurikulum")
                    ->with("error", "kurikulum tidak ditemukan.");
            }

            // 3. Simpan nama lembaga sebelum dihapus
            $kurikulumName = $kurikulum->name;

            // 4. Lakukan penghapusan data
            $kurikulum->delete();

            // 5. Redirect dengan pesan sukses yang menyertakan nama lembaga
            return redirect()
                ->route("admin.kurikulum")
                ->with(
                    "success",
                    "kurikulum <strong>" .
                        $kurikulumName .
                        "</strong> berhasil dihapus.",
                );
        } catch (\Exception $e) {
            // Jika terjadi error, kembali dengan pesan error
            return redirect()
                ->route("admin.kurikulum")
                ->with(
                    "error",
                    "Gagal menghapus kurikulum: " . $e->getMessage(),
                );
        }
    }
}
