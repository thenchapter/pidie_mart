<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSheetsKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $key = env('SHEETS_API_KEY');
        $header = $request->header('Authorization');

        if (! $key || $header !== 'Bearer ' . $key) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return $next($request);
    }
}