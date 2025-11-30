<?php

// app/Http/Controllers/Auth/PendidikAuthController.php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PendidikAuthController extends Controller
{
    public function showLoginForm()
    {
        return view("auth.pendidik.login"); // resources/views/auth/pendidik/login.blade.php
    }

    public function login(Request $request)
    {
        $request->validate([
            "nip" => "required",
            "password" => "required",
        ]);
        $credentials = [
            "nip" => $request->nip,
            "password" => $request->password,
        ];

        if (
            Auth::guard("pendidik")->attempt(
                $credentials,
                $request->filled("remember"),
            )
        ) {
            $request->session()->regenerate();
            return redirect()->intended(route("pendidik.dashboard"));
        }
        return back()
            ->withErrors(["nip" => "Kredensial salah"])
            ->withInput();
    }

    public function logout(Request $request)
    {
        Auth::guard("pendidik")->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route("pendidik.login");
    }
}
