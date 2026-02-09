<?php

use App\Http\Middleware\PreventBack;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
            'prevent-back' => PreventBack::class,
        ]);
        // $middleware->validateCsrfTokens(except: [
        //     '/',
        //     '/logout',
        //     '/auth/login',
        // ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
        $exceptions->respond(function (Response $response) {
            if ($response->getStatusCode() === 419) {
                return back()->withErrors(['error' => 'หน้าเว็บหมดอายุ กรุณาเข้าสู่ระบบใหม่']);
            }
            return $response;
        });
    })->create();
