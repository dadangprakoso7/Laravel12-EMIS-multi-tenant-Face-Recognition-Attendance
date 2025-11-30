<?php

// app/Http/Controllers/Auth/SantriAuthController.php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SantriAuthController extends Controller
{
    public function showLoginForm()
    {
        return view("auth.santri.login"); // resources/views/auth/santri/login.blade.php
    }

    public function login(Request $request)
    {
        $request->validate([
            "nis" => "required",
            "password" => "required",
        ]);
        $credentials = [
            "nis" => $request->nis,
            "password" => $request->password,
        ];
        if (
            Auth::guard("santri")->attempt(
                $credentials,
                $request->filled("remember"),
            )
        ) {
            $request->session()->regenerate();
            return redirect()->intended(route("santri.dashboard"));
        }
        return back()
            ->withErrors(["nis" => "Kredensial salah"])
            ->withInput();
    }

    public function logout(Request $request)
    {
        Auth::guard("santri")->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route("santri.login");
    }
}
