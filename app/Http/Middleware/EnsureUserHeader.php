<?php

namespace App\Http\Middleware;

use App\Models\Person;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHeader
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $userId = $request->header('X-USER-ID');

        if (!$userId || !is_numeric($userId)) {
            return response()->json(['message' => 'X-USER-ID header is required and must be numeric.'], 400);
        }

        $user = Person::find($userId);
        if (!$user) {
            return response()->json(['message' => 'User not found for given X-USER-ID.'], 404);
        }

        // bind current user to request
        $request->attributes->set('current_person', $user);

        return $next($request);
    }
}
