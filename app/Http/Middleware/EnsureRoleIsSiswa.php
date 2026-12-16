<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureRoleIsSiswa
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }
            return redirect()->route('login')->with('error', 'Silakan login sebagai Calon Siswa untuk mengakses portal ini.');
        }

        if (!Auth::user()->isSiswa()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized. Siswa access required.'], 403);
            }
            return redirect()->route('admin.dashboard')->with('info', 'Anda dialihkan ke Dashboard Admin PPDB.');
        }

        return $next($request);
    }
}
