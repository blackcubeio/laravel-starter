<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response('OK');
});

// Dboard bridge — boot Yii3 sub-app for /dboard routes
if (class_exists(\Blackcube\DboardBridge\DboardBridge::class)) {
    Route::any('/dboard/{path?}', function (\Illuminate\Http\Request $request) {
        // Build PSR-7 request from Laravel request (php://input is already consumed)
        $psrFactory = new \HttpSoft\Message\ServerRequestFactory();
        $streamFactory = new \HttpSoft\Message\StreamFactory();
        $psrRequest = $psrFactory->createServerRequest(
            $request->method(),
            $request->fullUrl(),
            $_SERVER,
        );
        $psrRequest = $psrRequest
            ->withQueryParams($request->query->all())
            ->withCookieParams($_COOKIE)
            ->withParsedBody($request->all())
            ->withBody($streamFactory->createStream($request->getContent()));
        foreach ($request->headers->all() as $name => $values) {
            $psrRequest = $psrRequest->withHeader($name, $values);
        }

        $psr = \Blackcube\DboardBridge\DboardBridge::handle(
            base_path(),
            debug: true,
            configDirectory: 'dboard',
            request: $psrRequest,
        );

        $response = response(
            $psr->getBody()->getContents(),
            $psr->getStatusCode(),
        );
        foreach ($psr->getHeaders() as $name => $values) {
            foreach ($values as $value) {
                $response->headers->set($name, $value, false);
            }
        }
        return $response;
    })->where('path', '.*');
}
