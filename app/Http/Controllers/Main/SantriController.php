<?php

namespace App\Http\Controllers\Main;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Santri;
use App\Models\Rombel;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth; // <-- Penting: Impor Facade Auth
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Str;
// use Illuminate\Validation\Rule;

class SantriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $userL = Auth::user();
        if ($userL && $userL->role === "admin") {
            $rows = Santri::orderBy("updated_at", "desc")->get();
        } else {
            $rows = Santri::where("nspq", $userL->nspq)
                ->orderBy("updated_at", "desc")
                ->get();
        }
        return view("user/admin/santri", compact("rows"), [
            "title" => "Semua Pendidiks",
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $rombels = collect();
        if (old("nspq")) {
            $rombels = Rombel::where("nspq", old("nspq"))->get();
        }

        $users = User::where("role", "lpq")->get();
        return view("user/admin/santri-create", compact("users", "rombels"), [
            "title" => "Semua Pendidiks",
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            "nspq" => "required",
            "nama_santri" => "required|string|max:255",
            "email_santri" => "nullable|email",
            "telepon_santri" => "nullable|string",
            "foto_santri" => "nullable|image|mimes:jpg,jpeg,png|max:2048",
            "tarif_spp" => "nullable|numeric",
            "descriptor" => "nullable",

            "rombel_id" => "",

            "password" => "required|string|min:6",
            "password2" => "required|same:password", // Validasi konfirmasi password
        ]);

        try {
            DB::beginTransaction();

            // Handle upload foto pendidik
            $fotoPath = null;
            if ($request->hasFile("foto_santri")) {
                $path = $request
                    ->file("foto_santri")
                    ->store("foto_santri", "public");
                $fotoPath = "/storage/" . $path;
            }

            // Generate NIP: NSPQ + 02 + YY + MM + 2 digit random
            $now = Carbon::now();
            $nis = $validated["nspq"] . "01" . $now->format("m") . rand(10, 99);

            // Simpan pendidik
            Santri::create([
                "nama_santri" => $validated["nama_santri"],
                "status" => "active",
                "email_santri" => $validated["email_santri"],
                "telepon_santri" => $validated["telepon_santri"],
                "foto_pendidik" => $fotoPath,
                "nspq" => $validated["nspq"],
                "nis" => $nis,

                "rombel_id" => $validated["rombel_id"],

                "password" => bcrypt($validated["password"]),
                "tarif_spp" => $validated["tarif_spp"],
                "descriptor" => $validated["descriptor"],
            ]);

            DB::commit();
            return redirect()
                ->route("admin.santri")
                ->with(
                    "success",
                    "Santri <strong>" .
                        $validated["nama_santri"] .
                        "</strong> berhasil ditambahkan",
                );
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->with("danger", "Gagal menyimpan: " . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $row = Santri::where("id", $id)->get();

        $rombels = Rombel::where("nspq", $row[0]["nspq"])->get();

        if ($row->isEmpty()) {
            return redirect()
                ->route("admin.santri")
                ->with("danger", "User tidak ditemukan");
        }

        $userL = Auth::user();
        if ($userL->role !== "admin" && $row[0]->nspq !== $userL->nspq) {
            return redirect()
                ->route("admin.santri")
                ->with("danger", "Anda tidak memiliki akses ke data ini");
        }
        return view("user/admin/santri-detail", compact("row", "rombels"), [
            "title" => "",
        ]);
    }

    public function getRombelByNspq(Request $request)
    {
        $nspq = $request->query("nspq");

        if (!$nspq) {
            return response()->json([]);
        }

        $rombels = Rombel::where("nspq", $nspq)
            ->select("id", "nama_rombel")
            ->get();
        \Log::info("Data rombel ditemukan: " . $rombels->count());

        return response()->json($rombels);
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
        $validatedData = $request->validate([
            "nama_santri" => "required",
            "nspq" => "required",
            "email_santri" => "",
            "nis" => "",
            "telepon_santri" => "",
            "tarif_spp" => "",
            "rombel_id" => "",
            "hapus_foto" => "",
            "foto_santri" => "nullable|image|mimes:jpeg,png,jpg|max:2048",
            "descriptor" => "nullable",
        ]);

        $santri = Santri::findOrFail($id);

        try {
            // Penanganan penghapusan gambar
            if ($request->filled("hapus_foto") && $request->hapus_foto == "1") {
                $this->deleteImage($santri->foto_pendidik);
                $validatedData["foto_santri"] = null;
            }
            // Penanganan upload gambar baru
            elseif ($request->hasFile("foto_santri")) {
                // Hapus gambar lama jika ada
                $this->deleteImage($santri->foto_pendidik);

                // Upload gambar baru
                $image = $request->file("foto_santri");
                $imageName =
                    "santri" .
                    Str::slug($validatedData["nama_santri"]) .
                    "_" .
                    time() .
                    "." .
                    $image->extension();
                $path = $image->storeAs("foto_santri", $imageName, "public");
                $validatedData["foto_santri"] = "/storage/" . $path;
            } else {
                // Jika tidak ada perubahan gambar
                unset($validatedData["foto_santri"]);
            }

            // Update data
            $santri->update($validatedData);

            return redirect(route("admin.santri"))->with(
                "success",
                "Santri: " . $santri->nama_santri . " berhasil diubah",
            );
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with("danger", "Gagal mengubah data: " . $e->getMessage())
                ->withInput();
        }
    }

    public function statusUpdate(Request $request, string $id)
    {
        try {
            $santri = Santri::findOrFail($id);
            $status = $request->input("status");

            if ($status === "active" or $status === "inactive") {
                $santri->status = $status;
                $santri->save();
                return redirect()
                    ->route("admin.santri")
                    ->with(
                        "success",
                        "Status <strong>" .
                            $santri->nama_santri .
                            "</strong> berhasil diperbarui menjadi <b>" .
                            $status .
                            "</b>.",
                    );
            } else {
                return redirect()
                    ->route("admin.santri")
                    ->with("error", "Status tidak dikenali");
            }
        } catch (\Exception $e) {
            return redirect()
                ->route("admin.santri")
                ->with("danger", "Terjadi kesalahan: " . $e->getMessage());
        }
    }

    protected function deleteImage($imagePath)
    {
        if (!$imagePath) {
            return;
        }

        // Konversi URL ke path storage
        if (strpos($imagePath, "/storage/") === 0) {
            $storagePath = str_replace("/storage/", "", $imagePath);
        }
        // Jika sudah path relatif
        else {
            $storagePath = $imagePath;
        }

        // Hapus dari storage
        if (Storage::disk("public")->exists($storagePath)) {
            Storage::disk("public")->delete($storagePath);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            // 1. Cari lembaga berdasarkan ID
            $santri = Santri::find($id);
            $this->deleteImage($santri->foto_santri);
            // 2. Periksa apakah lembaga ditemukan
            if (!$santri) {
                return redirect()
                    ->route("admin.santri")
                    ->with("error", "santri tidak ditemukan.");
            }

            // 3. Simpan nama lembaga sebelum dihapus
            $santriName = $santri->nama_santri;

            // 4. Lakukan penghapusan data
            $santri->delete();

            // 5. Redirect dengan pesan sukses yang menyertakan nama lembaga
            return redirect()
                ->route("admin.santri")
                ->with(
                    "success",
                    "santri <strong>" .
                        $santriName .
                        "</strong> berhasil dihapus.",
                );
        } catch (\Exception $e) {
            // Jika terjadi error, kembali dengan pesan error
            return redirect()
                ->route("admin.pendisantridik")
                ->with("error", "Gagal menghapus Lembaga: " . $e->getMessage());
        }
    }
}
