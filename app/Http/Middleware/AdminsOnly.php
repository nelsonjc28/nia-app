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
        if (Auth::user()->role_id == self::ADMIN || Auth::user()->role_id == self::INSTRUCTOR || Auth::user()->role_id == self::PHOTOGRAPHER) {
            return $next($request);
        }
        return redirect()->back()->with('message', 'Unauthorized');
    }
}
