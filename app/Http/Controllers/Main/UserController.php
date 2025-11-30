<?php

namespace App\Http\Controllers\Main;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $rows = User::where("role", "lpq")
            ->orderBy("updated_at", "desc")
            ->paginate(10);
        return view("user/admin/lembaga", compact("rows"), [
            "title" => "Semua Lembaga Pendidikan",
        ]);
    }

    public function create()
    {
        return view("user/admin/lembaga-create", [
            "title" => "Semua Lembaga Pendidikan",
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            "name" => "required|string|max:255",
            "email" => "required|email|unique:users,email",
            "password" => "required|string|min:6",
            "password2" => "required|same:password", // Validasi konfirmasi password
            "nspq" => "required|string|unique:users,nspq", // Ganti nomer_statistik dengan nspq
            "telepon" => "required|string",
            "alamat" => "required|string",
            "status" => "required",
        ]);

        try {
            // Simpan user baru
            $user = User::create([
                "name" => $validated["name"],
                "email" => $validated["email"],
                "password" => bcrypt($validated["password"]),
                "role" => "lpq", // Set role statis
                "nspq" => $validated["nspq"], // Simpan nspq ke kolom nomer_statistik
                "telepon" => $validated["telepon"],
                "alamat" => $validated["alamat"],
                "email_verified_at" => now(), // Verifikasi email otomatis
                "status" => $validated["status"],
            ]);

            // return redirect()->route('admin.user')->with('success', 'User '.$validated['name'].' berhasil ditambahkan.');
            return redirect()
                ->route("admin.lembaga")
                ->with(
                    "success",
                    "Lembaga <strong>" .
                        $validated["name"] .
                        "</strong> berhasil ditambahkan",
                );
        } catch (\Exception $e) {
            return back()
                ->with(
                    "danger",
                    "Gagal Membuat Lembaga Baru: " . $e->getMessage(),
                )
                ->withInput();
        }
    }
    public function show(string $id)
    {
        $lembaga = User::where("id", $id)->where("role", "lpq")->get();
        if ($lembaga->isEmpty()) {
            return redirect()
                ->route("admin.lembaga")
                ->with("danger", "Lembaga tidak ditemukan");
        }

        if (auth()->check() && auth()->user()->role === "lpq") {
            if (auth()->user()->nspq !== $lembaga[0]->nspq) {
                // Jika nspq tidak cocok, redirect dengan pesan error
                return redirect()
                    ->route("admin.lembaga")
                    ->with(
                        "danger",
                        "Anda tidak memiliki izin untuk mengubah lembaga ini.",
                    );
            }
        }

        return view("user/admin/lembaga-detail", compact("lembaga"), [
            "title" => "",
        ]);
    }
    public function update(Request $request, string $id)
    {
        // Validasi data input
        $validated = $request->validate([
            "name" => "required|string|max:255",
            "email" => "required|email|max:255|unique:users,email," . $id,
            "telepon" => "required|string",
            "alamat" => "required|string",
            "status" => "required|string",
        ]);

        try {
            // Update data user berdasarkan ID
            User::where("id", $id)->update($validated);

            return redirect()
                ->route("admin.lembaga")
                ->with(
                    "success",
                    "Data Lembaga <strong>" .
                        $validated["name"] .
                        "</strong> berhasil diperbarui.",
                );
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with(
                    "error",
                    "Gagal memperbarui data Lembaga: " . $e->getMessage(),
                );
        }
    }

    public function statusUpdate(Request $request, string $id)
    {
        try {
            $user = User::findOrFail($id);
            $status = $request->input("status");

            if ($status === "active" or $status === "inactive") {
                $user->status = $status;
                $user->save();
                return redirect()
                    ->route("admin.lembaga")
                    ->with(
                        "success",
                        "Status <strong>" .
                            $user->name .
                            "</strong> berhasil diperbarui menjadi <b>" .
                            $status .
                            "</b>.",
                    );
            } else {
                return redirect()
                    ->route("admin.lembaga")
                    ->with("error", "Status tidak dikenali");
            }
        } catch (\Exception $e) {
            return redirect()
                ->route("admin.lembaga")
                ->with("error", "Terjadi kesalahan: " . $e->getMessage());
        }
    }
    public function destroy(string $id)
    {
        try {
            // 1. Cari lembaga berdasarkan ID
            $lembaga = User::find($id);

            // 2. Periksa apakah lembaga ditemukan
            if (!$lembaga) {
                return redirect()
                    ->route("admin.lembaga")
                    ->with("error", "Lembaga tidak ditemukan.");
            }

            // 3. Simpan nama lembaga sebelum dihapus
            $lembagaName = $lembaga->name;

            // 4. Lakukan penghapusan data
            $lembaga->delete();

            // 5. Redirect dengan pesan sukses yang menyertakan nama lembaga
            return redirect()
                ->route("admin.lembaga")
                ->with(
                    "success",
                    "Lembaga <strong>" .
                        $lembagaName .
                        "</strong> berhasil dihapus.",
                );
        } catch (\Exception $e) {
            // Jika terjadi error, kembali dengan pesan error
            return redirect()
                ->route("admin.lembaga")
                ->with("error", "Gagal menghapus Lembaga: " . $e->getMessage());
        }
    }
}
