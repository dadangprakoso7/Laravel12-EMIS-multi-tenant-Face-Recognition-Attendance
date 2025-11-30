<?php

// app/Http/Controllers/Auth/UserAuthController.php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserAuthController extends Controller
{
    public function showLoginForm()
    {
        return view("auth.user.login"); // resources/views/auth/user/login.blade.php
    }

    public function login(Request $request)
    {
        $request->validate([
            "email" => "required|email",
            "password" => "required",
        ]);
        $credentials = $request->only("email", "password");

        if (
            Auth::guard("web")->attempt(
                $credentials,
                $request->filled("remember"),
            )
        ) {
            $request->session()->regenerate();
            return redirect()->intended(route("dashboard"));
        }
        return back()
            ->withErrors(["email" => "Kredensial salah"])
            ->withInput();
    }

    public function logout(Request $request)
    {
        Auth::guard("web")->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route("login");
    }
}
