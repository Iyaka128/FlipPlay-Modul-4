<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = auth('api')->user();

        if (! $user || $user->role !== $role) {
            return response()->json([
                'message' => 'Akses ditolak. Role ' . $role . ' diperlukan.',
            ], 403);
        }

        return $next($request);
    }
}
