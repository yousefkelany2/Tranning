<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckPermission
{
    public function handle(Request $request, Closure $next, $permission)
    {
        $user = auth('api')->user();


        if (!$user) {
            return response()->json(['message' => 'User is not authenticated.'], 401);
        }


        if (! $user->can($permission)) {

            return response()->json(['message' => 'User does not have the right permissions.'], 403);
            
        }

        return $next($request);
    }
}
