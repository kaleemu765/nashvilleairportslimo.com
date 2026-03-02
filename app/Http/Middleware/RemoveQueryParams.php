<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RemoveQueryParams
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->query()) {
            return redirect()->to($request->url(), 301);
        }

        return $next($request);
    }
}
