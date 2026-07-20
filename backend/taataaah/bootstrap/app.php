<?php

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->redirectGuestsTo(fn () => null);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // This is a JSON-only API with no login page, so an unauthenticated
        // request should always get a clean 401 JSON response - never a
        // redirect. Laravel's default handler only returns JSON when the
        // request's Accept header says so (expectsJson()), and otherwise
        // falls back to redirect()->guest($exception->redirectTo() ?? route('login')),
        // which crashes with a RouteNotFoundException since this app has no
        // 'login' route. Many clients (Postman/Newman among them) don't send
        // an Accept: application/json header by default, so that fallback
        // path was getting hit in practice. Checking the request path instead
        // of the Accept header sidesteps that entirely for API routes.
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }
        });
    })
    ->create();