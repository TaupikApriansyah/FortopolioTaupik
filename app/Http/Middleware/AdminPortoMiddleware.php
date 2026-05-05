<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminPortoMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->get('admin_porto_authenticated')) {
            return redirect()
                ->route('admin.login')
                ->withErrors(['password' => 'Silakan masuk melalui /adminporto terlebih dahulu.']);
        }

        return $next($request);
    }
}
