<?php

namespace App\Http\Controllers\Main;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\Periode;

class PeriodeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rows = Periode::orderBy("tahun", "desc")
            ->orderBy("bulan", "desc")
            ->paginate(10);
        return view("user/admin/periode", compact("rows"), [
            "title" => "Semua Periode",
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("user/admin/periode-create", [
            "title" => "Semua Periode",
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            "bulan" => "required|string",
            "tahun" => "required|string|digits:4",
            "status" => "required|in:draft,on-going",
        ]);

        // Cek kombinasi bulan dan tahun
        $exists = Periode::where("bulan", $validated["bulan"])
            ->where("tahun", $validated["tahun"])
            ->exists();

        // Jika kombinasi bulan dan tahun sudah ada, kembalikan error
        if ($exists) {
            return back()
                ->with(
                    "danger",
                    "Periode untuk bulan dan tahun tersebut sudah ada.",
                )
                ->withInput();
        }

        try {
            // Simpan periode baru jika validasi unik berhasil
            $periode = Periode::create([
                "bulan" => $validated["bulan"],
                "tahun" => $validated["tahun"],
                "status" => $validated["status"],
            ]);

            return redirect()
                ->route("admin.periode")
                ->with("success", "Periode berhasil ditambahkan.");
        } catch (\Exception $e) {
            return back()
                ->with(
                    "danger",
                    "Gagal menambahkan periode: " . $e->getMessage(),
                )
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
        $validated = $request->validate([
            "status" => "required|in:draft,on-going,ended",
        ]);

        try {
            $periode = Periode::findOrFail($id);
            $periode->update(["status" => $validated["status"]]);

            return back()->with(
                "success",
                "Status periode berhasil diperbarui.",
            );
        } catch (\Exception $e) {
            return back()->with(
                "danger",
                "Gagal memperbarui status: " . $e->getMessage(),
            );
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $periode = Periode::findOrFail($id);
            $periode->delete();

            return back()->with("success", "Periode berhasil dihapus.");
        } catch (\Exception $e) {
            return back()->with(
                "danger",
                "Gagal menghapus periode: " . $e->getMessage(),
            );
        }
    }
}
