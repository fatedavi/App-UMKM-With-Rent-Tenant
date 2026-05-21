<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectUsersTo(function () {
            if (\Illuminate\Support\Facades\Auth::check()) {
                return \Illuminate\Support\Facades\Auth::user()->isAdmin()
                    ? route('admin.dashboard')
                    : route('pedagang.dashboard');
            }
            return '/';
        });
        
        $middleware->redirectGuestsTo(function () {
            return route('login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
