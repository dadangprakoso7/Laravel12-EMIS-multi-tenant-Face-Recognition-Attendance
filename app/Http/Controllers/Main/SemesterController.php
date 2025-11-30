<?php

namespace App\Http\Controllers\Main;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\Semester;

class SemesterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rows = Semester::orderBy("tahun_ajaran", "desc")
            ->orderBy("semester", "desc")
            ->paginate(10);
        return view("user/admin/semester", compact("rows"), [
            "title" => "Semua Semester",
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("user/admin/semester-create", [
            "title" => "Semua Lembaga Pendidikan",
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            "semester" => "required|in:1,2",
            "tahun_ajaran" => "required|string|digits:4",
            "tahun_ajaran2" => [
                "required",
                "string",
                "digits:4",
                function ($attribute, $value, $fail) use ($request) {
                    // Konversi string ke integer untuk perbandingan
                    $tahunAwal = (int) $request->input("tahun_ajaran");
                    $tahunAkhir = (int) $value;

                    // Periksa apakah tahun akhir adalah satu tahun setelah tahun awal
                    if ($tahunAkhir !== $tahunAwal + 1) {
                        $fail(
                            "Tahun akhir harus satu tahun setelah tahun awal.",
                        );
                    }
                },
            ],
            "status" => "required|in:draft,on-going",
        ]);

        // ... sisanya sama
        $tahunAjaranGabung =
            $validated["tahun_ajaran"] . "/" . $validated["tahun_ajaran2"];

        // Cek kombinasi semester + tahun ajaran
        $exists = Semester::where("semester", $validated["semester"])
            ->where("tahun_ajaran", $tahunAjaranGabung)
            ->exists();

        if ($exists) {
            return back()
                ->with(
                    "danger",
                    "Semester dengan tahun ajaran tersebut sudah ada.",
                )
                ->withInput();
        }

        try {
            $semester = Semester::create([
                "semester" => $validated["semester"],
                "tahun_ajaran" => $tahunAjaranGabung,
                "status" => $validated["status"],
                "tanggal_mulai" => now(),
                "tanggal_selesai" => now(),
            ]);

            return redirect()
                ->route("admin.semester")
                ->with("success", "Semester berhasil ditambahkan.");
        } catch (\Exception $e) {
            return back()
                ->with(
                    "danger",
                    "Gagal menambahkan semester: " . $e->getMessage(),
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
            $periode = Semester::findOrFail($id);
            $periode->update(["status" => $validated["status"]]);

            return back()->with(
                "success",
                "Status Semester berhasil diperbarui.",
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
            $periode = Semester::findOrFail($id);
            $periode->delete();

            return back()->with("success", "Semester berhasil dihapus.");
        } catch (\Exception $e) {
            return back()->with(
                "danger",
                "Gagal menghapus Semester: " . $e->getMessage(),
            );
        }
    }
}
