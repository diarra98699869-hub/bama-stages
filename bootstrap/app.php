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
        // Alias du middleware de protection admin (approuvé ou super admin)
        $middleware->alias([
            'admin.approved' => \App\Http\Middleware\EnsureAdminApproved::class,
            'stagiaire.only' => \App\Http\Middleware\EnsureStagiaire::class,
            'entreprise.only' => \App\Http\Middleware\EnsureEntreprise::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
