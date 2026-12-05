<?php

use App\Http\Middleware\EnsureAccountActive;
use App\Http\Middleware\EnsureAccountRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [EnsureAccountActive::class, AuthenticateSession::class]);

        $middleware->alias([
            'role' => EnsureAccountRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (HttpException $exception, Request $request) {
            // CSRF vẫn chặn yêu cầu lỗi. Nếu phiên đã hết thì yêu cầu đăng nhập lại.
            if ($exception->getPrevious() instanceof TokenMismatchException
                && $request->user() === null
                && ! $request->expectsJson()
                && ! $request->is('api/*')) {
                return redirect()->route('login')->withErrors([
                    'login' => 'Phiên làm việc đã hết hạn. Vui lòng đăng nhập lại.',
                ]);
            }
        });

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
