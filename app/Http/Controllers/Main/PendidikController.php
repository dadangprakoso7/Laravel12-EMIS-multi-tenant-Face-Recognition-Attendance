<?php

namespace App\Http\Controllers\Main;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Pendidik;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth; // <-- Penting: Impor Facade Auth
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Str;
// use Illuminate\Validation\Rule;

class PendidikController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $userL = Auth::user();
        if ($userL && $userL->role === "admin") {
            $rows = Pendidik::orderBy("updated_at", "desc")->get();
        } else {
            $rows = Pendidik::where("nspq", $userL->nspq)
                ->orderBy("updated_at", "desc")
                ->get();
        }
        return view("user/admin/pendidik", compact("rows"), [
            "title" => "Semua Pendidiks",
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::where("role", "lpq")->get();
        return view("user/admin/pendidik-create", compact("users"), [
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

            "nama_pendidik" => "required|string|max:255",
            "email_pendidik" => "nullable|email",
            "telepon_pendidik" => "nullable|string",
            "foto_pendidik" => "nullable|image|mimes:jpg,jpeg,png|max:4048",
            "password" => "required|string|min:6",
            "password2" => "required|same:password", // Validasi konfirmasi password
            "jabatan" => "nullable|string|max:100",
            "upah_harian" => "nullable|numeric",
            "tunjangan_jabatan" => "nullable|numeric",
            "descriptor" => "nullable",
        ]);

        try {
            DB::beginTransaction();

            // Handle upload foto pendidik
            $fotoPath = null;
            if ($request->hasFile("foto_pendidik")) {
                $path = $request
                    ->file("foto_pendidik")
                    ->store("foto_pendidik", "public");
                $fotoPath = "/storage/" . $path;
            }

            // Generate NIP: NSPQ + 02 + YY + MM + 2 digit random
            $now = Carbon::now();
            $nip = $validated["nspq"] . "02" . $now->format("m") . rand(10, 99);

            // Simpan pendidik
            Pendidik::create([
                "nama_pendidik" => $validated["nama_pendidik"],
                "status" => "active",
                "email_pendidik" => $validated["email_pendidik"],
                "telepon_pendidik" => $validated["telepon_pendidik"],
                "foto_pendidik" => $fotoPath,
                "nspq" => $validated["nspq"],
                "nip" => $nip,
                "password" => bcrypt($validated["password"]),
                "jabatan" => $validated["jabatan"],
                "upah_harian" => $validated["upah_harian"],
                "tunjangan_jabatan" => $validated["tunjangan_jabatan"],
                "descriptor" => $validated["descriptor"],
            ]);

            DB::commit();
            return redirect()
                ->route("admin.pendidik")
                ->with(
                    "success",
                    "Pendidik <strong>" .
                        $validated["nama_pendidik"] .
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
        $row = Pendidik::where("id", $id)->get();
        if ($row->isEmpty()) {
            return redirect()
                ->route("admin.pendidik")
                ->with("danger", "User tidak ditemukan");
        }
        $userL = Auth::user();
        if ($userL->role !== "admin" && $row[0]->nspq !== $userL->nspq) {
            return redirect()
                ->route("admin.pendidik")
                ->with("danger", "Anda tidak memiliki akses ke data ini");
        }
        return view("user/admin/pendidik-detail", compact("row"), [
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
        $validatedData = $request->validate([
            "nama_pendidik" => "required",
            "nspq" => "",
            "email_pendidik" => "",
            "nip" => "",
            "telepon_pendidik" => "",
            "upah_harian" => "",
            "tunjangan_jabatan" => "",
            "jabatan" => "",
            "hapus_foto" => "",
            "foto_pendidik" => "nullable|image|mimes:jpeg,png,jpg|max:4048",
            "descriptor" => "nullable",
        ]);

        $pendidik = Pendidik::findOrFail($id);

        try {
            // Penanganan penghapusan gambar
            if ($request->filled("hapus_foto") && $request->hapus_foto == "1") {
                $this->deleteImage($pendidik->foto_pendidik);
                $validatedData["foto_pendidik"] = null;
            }
            // Penanganan upload gambar baru
            elseif ($request->hasFile("foto_pendidik")) {
                // Hapus gambar lama jika ada
                $this->deleteImage($pendidik->foto_pendidik);

                // Upload gambar baru
                $image = $request->file("foto_pendidik");
                $imageName =
                    "pendidik_" .
                    Str::slug($validatedData["nama_pendidik"]) .
                    "_" .
                    time() .
                    "." .
                    $image->extension();
                $path = $image->storeAs("foto_pendidik", $imageName, "public");
                $validatedData["foto_pendidik"] = "/storage/" . $path;
            } else {
                // Jika tidak ada perubahan gambar
                unset($validatedData["foto_pendidik"]);
            }

            // Update data
            $pendidik->update($validatedData);

            return redirect(route("admin.pendidik"))->with(
                "success",
                "Pendidik: " . $pendidik->nama_pendidik . " berhasil diubah",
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
            $pendidik = Pendidik::findOrFail($id);
            $status = $request->input("status");

            if ($status === "active" or $status === "inactive") {
                $pendidik->status = $status;
                $pendidik->save();
                return redirect()
                    ->route("admin.pendidik")
                    ->with(
                        "success",
                        "Status <strong>" .
                            $pendidik->nama_pendidik .
                            "</strong> berhasil diperbarui menjadi <b>" .
                            $status .
                            "</b>.",
                    );
            } else {
                return redirect()
                    ->route("admin.pendidik")
                    ->with("error", "Status tidak dikenali");
            }
        } catch (\Exception $e) {
            return redirect()
                ->route("admin.pendidik")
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
            $pendidik = Pendidik::find($id);
            $this->deleteImage($pendidik->foto_pendidik);
            // 2. Periksa apakah lembaga ditemukan
            if (!$pendidik) {
                return redirect()
                    ->route("admin.pendidik")
                    ->with("error", "Pendidik tidak ditemukan.");
            }

            // 3. Simpan nama lembaga sebelum dihapus
            $pendidikName = $pendidik->nama_pendidik;

            // 4. Lakukan penghapusan data
            $pendidik->delete();

            // 5. Redirect dengan pesan sukses yang menyertakan nama lembaga
            return redirect()
                ->route("admin.pendidik")
                ->with(
                    "success",
                    "Pendidik <strong>" .
                        $pendidikName .
                        "</strong> berhasil dihapus.",
                );
        } catch (\Exception $e) {
            // Jika terjadi error, kembali dengan pesan error
            return redirect()
                ->route("admin.pendidik")
                ->with("error", "Gagal menghapus Lembaga: " . $e->getMessage());
        }
    }
}
