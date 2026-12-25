<?php

declare(strict_types=1);

use Blackcube\Graphql\Middlewares\LaravelGraphqlMiddleware;
use Blackcube\Ssr\LaravelSsrRoutingMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withProviders()
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->append(LaravelGraphqlMiddleware::class);
        $middleware->append(LaravelSsrRoutingMiddleware::class);
        if (class_exists(\Blackcube\DboardBridge\DboardBridge::class)) {
            $middleware->validateCsrfTokens(except: [
                'dboard/*',
                'dboard',
            ]);
            $middleware->encryptCookies(except: [
                'PHPSESSID',
                'access_token',
                '_csrf',
            ]);
        }
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();
