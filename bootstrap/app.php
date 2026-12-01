<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Full Blade setup (Inertia middleware removed)

        $middleware->validateCsrfTokens(except: [
            'api/*',
        ]);

        $middleware->alias([
            'role'                      => \App\Http\Middleware\CheckRole::class,
            'only.instruktur.register'  => \App\Http\Middleware\EnsureOnlyInstrukturRegistration::class,
            'owasp.login'               => \App\Http\Middleware\OWASPLoginMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Handle 403 Forbidden — render halaman Blade khusus
        $exceptions->render(function (HttpException $e, Request $request) {
            if ($e->getStatusCode() === 403 && !$request->expectsJson() && !$request->is('api/*')) {
                $message = $e->getMessage() ?: 'Anda tidak memiliki izin untuk mengakses halaman ini.';

                return response()->view('errors.403', [
                    'userRole'      => $request->user()?->role?->name ?? 'Tidak Diketahui',
                    'requiredRoles' => [],
                    'attemptedUrl'  => $request->path(),
                    'dashboardUrl'  => '/dashboard',
                    'message'       => $message,
                ], 403);
            }

            // Handle 404 Not Found — render halaman Blade khusus
            if ($e->getStatusCode() === 404 && !$request->expectsJson() && !$request->is('api/*')) {
                return response()->view('errors.404', [
                    'attemptedUrl' => $request->path(),
                    'dashboardUrl' => '/dashboard',
                ], 404);
            }
        });
    })->create();
