<?php
// app/Http/Middleware/CheckActive.php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Support\Facades\Auth;

class CheckActive
{
    public function handle($request, Closure $next, $guard = null)
    {
        $guard = $guard ?: "web";
        if (Auth::guard($guard)->check()) {
            $user = Auth::guard($guard)->user();
            if (isset($user->status) && $user->status !== "active") {
                Auth::guard($guard)->logout();
                // invalid session cookie for that guard (optionally invalidate)
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                // redirect to proper login route depending on guard
                $loginRoute = match ($guard) {
                    "pendidik" => route("pendidik.login"),
                    "santri" => route("santri.login"),
                    default => route("login"),
                };
                return redirect($loginRoute)->with(
                    "error",
                    "Akun Anda tidak aktif.",
                );
            }
        }
        return $next($request);
    }
}
