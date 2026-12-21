<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string $role)
    {
        $user = $request->user();

        if (! $user || $user->role !== $role) {
            abort(403, 'Доступ запрещён');
        }

        if ($user->is_blocked) {
            abort(403, 'Ваш аккаунт заблокирован');
        }

        return $next($request);
    }
}
