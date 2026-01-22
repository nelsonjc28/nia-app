<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Middleware aliases (custom + standard)
        $middleware->alias([
            'AdminsOnly' => \App\Http\Middleware\AdminsOnly::class,
            'ApiAdmin' => \App\Http\Middleware\ApiAdmin::class,
        ]);

        // Add session and cookie middleware to API routes (needed for web session auth)
        $middleware->api(prepend: [
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        ]);

        // Redirect guests to login
        $middleware->redirectGuestsTo('/login');

        // Redirect authenticated users to home
        $middleware->redirectUsersTo('/home');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //$exceptions->renderable(function (\Illuminate\Session\TokenMismatchException $e) {
          //  return redirect()->route('login');
        //});
    })
    ->create();
