<?php
// app/Http/Middleware/CheckRole.php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle($request, Closure $next, $role)
    {
        // guard web digunakan untuk Users (admin, lpq)
        if (!Auth::guard("web")->check()) {
            return redirect()->route("login");
        }
        $user = Auth::guard("web")->user();
        if ($user->role !== $role) {
            abort(403, "Unauthorized");
        }
        return $next($request);
    }
}
