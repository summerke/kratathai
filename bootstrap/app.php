<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // The OAuth consent screen (MCP) is for admins, so guests there log in through the admin; everyone else as a customer.
        $middleware->redirectGuestsTo(fn (Request $request): string => $request->is('oauth/*') ? '/admin/login' : route('login'));
        $middleware->redirectUsersTo(fn (): string => route('account.orders'));
        $middleware->preventRequestForgery(except: ['webhooks/mollie', 'webhooks/paynl/*']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->expectsJson(),
        );
    })->create();
