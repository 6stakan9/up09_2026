<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureNotBlocked
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if ($user && $user->is_blocked && in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Ваш аккаунт заблокирован'], 403);
            }
            return back()->withErrors(['blocked' => 'Ваш аккаунт заблокирован. Действия ограничены.']);
        }

        return $next($request);
    }
}
