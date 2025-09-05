<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
{
    $user = $request->user();
    \Log::info('RoleMiddleware Debug', [
        'user_id' => $user?->id,
        'user_role' => $user?->role,
        'expected_roles' => $roles,
    ]);
    if (!$user || !in_array($user->role, $roles)) {
        return response()->json(['message' => 'Unauthorized'], 403);
    }
    return $next($request);
}
}
