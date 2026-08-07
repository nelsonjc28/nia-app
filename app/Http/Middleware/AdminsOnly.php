<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminsOnly
{
    protected const ADMIN = 1;
    protected const INSTRUCTOR = 2;
    protected const PHOTOGRAPHER = 4;

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $roleId = Auth::user()->role_id;

        if ($roleId == self::ADMIN || $roleId == self::INSTRUCTOR || $roleId == self::PHOTOGRAPHER) {
            return $next($request);
        }

        return redirect()->route('home')->with('message', 'Unauthorized');
    }
}
