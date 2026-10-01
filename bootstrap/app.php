<?php

use App\Http\Middleware\HandleInertiaRequests;
use App\Support\Seo;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Behind the Caddy edge proxy in production: honour X-Forwarded-* (HTTPS, client IP).
        $middleware->trustProxies(at: '*');

        $middleware->web(append: [
            HandleInertiaRequests::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Public-site errors render through Pages/Error.vue. In debug mode 5xx keep Laravel's error page.
        $exceptions->respond(function (Response $response, Throwable $e, Request $request) {
            $status = $response->getStatusCode();
            $messages = [
                403 => ['Not for you, sorry.', "This page exists, but you're not allowed to see it."],
                404 => ['This page took a walk.', "It may have moved, or it never existed. Let's get you somewhere useful."],
                500 => ['Something broke.', "That's on me. Try again in a minute."],
                503 => ['Back in a moment.', "I'm doing a little maintenance. Grab a chai and check back soon."],
            ];

            if (! isset($messages[$status]) || ($status >= 500 && config('app.debug'))
                || $request->expectsJson() || $request->is('admin', 'admin/*') || $request->hasHeader('X-Livewire')) {
                return $response;
            }

            [$title, $message] = $messages[$status];

            return Inertia::render('Error', [
                'status' => $status,
                'title' => $title,
                'message' => $message,
                'site' => HandleInertiaRequests::site(), // shared props may not have run (e.g. unmatched routes)
                'seo' => Seo::make(['title' => $title, 'description' => $message, 'robots' => 'noindex', 'canonical' => null]),
            ])->toResponse($request)->setStatusCode($status);
        });
    })->create();
