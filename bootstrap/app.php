<?php

use App\Http\Middleware\RoleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Aplikasi berjalan di balik proxy HTTPS (preview/hosting).
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);

        // Arahkan tamu ke halaman login yang sesuai area yang dibuka.
        $middleware->redirectGuestsTo(function (Request $request): string {
            return match (true) {
                $request->is('admin', 'admin/*') => route('auth.admin.login'),
                $request->is('pemilik', 'pemilik/*', 'kelola/*') => route('auth.pemilik.login'),
                default => route('auth.customer.login'),
            };
        });

        $middleware->redirectUsersTo(fn (Request $request) => $request->user()->dashboardRoute());
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Sesi/token kedaluwarsa: kembalikan isian form, jangan hilang diam-diam.
        $exceptions->render(function (HttpException $e, Request $request) {
            if ($e->getPrevious() instanceof TokenMismatchException && ! $request->expectsJson()) {
                return back()
                    ->withInput($request->except(['password', 'password_confirmation', '_token']))
                    ->with('warning', 'Sesi Anda berakhir. Isian form sudah dikembalikan, silakan kirim ulang.');
            }

            return null;
        });
    })->create();
