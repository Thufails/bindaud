<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckLevel
{
    public function handle(Request $request, Closure $next, ...$levels)
    {
        if (! auth()->check() || ! in_array(auth()->user()->level, $levels, true)) {
            abort(403, 'Akses ditolak. Level Anda tidak punya izin untuk halaman ini.');
        }
        return $next($request);
    }
}