<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Enums\UserRole;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();
        
        if (!$user || !in_array($user->role->value, $roles)) {
            return response()->json(['message' => 'Unauthorized. You do not have permission to access this resource.'], 403);
        }

        return $next($request);
    }
}