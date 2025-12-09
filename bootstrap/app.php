<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\ApiKeyMiddleware;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
return Application::configure(basePath: dirname(__DIR__))
->withMiddleware(function (Middleware $middleware) {
    $middleware->appendToGroup('api',ApiKeyMiddleware::class);
})
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withExceptions(function (Exceptions $exceptions): void {

    $exceptions->renderable(function (ModelNotFoundException $e, Request $request) {
        return response()->json([
            'error' => [
                'code'    => 'NOT_FOUND',
                'message' => 'Resource not found.',
                'errors'  => null,
            ],
        ], 404);
    });

    $exceptions->renderable(function (NotFoundHttpException $e, Request $request) {
        return response()->json([
            'error' => [
                'code'    => 'NOT_FOUND',
                'message' => 'Resource not found.',
                'errors'  => null,
            ],
        ], 404);
    });

    $exceptions->renderable(function (ValidationException $e, Request $request) {
        if ($request->is('api/*')) {
            return response()->json([
                'error' => [
                    'code'    => 'VALIDATION_ERROR',
                    'message' => 'The given data was invalid.',
                    'errors'  => $e->errors(),
                ],
            ], 422);
        }
    });

    $exceptions->renderable(function (\Throwable $e, Request $request) {
    if ($request->is('api/*')) {
        return response()->json([
            'error' => [
                'code'    => 'SERVER_ERROR',
                'message' => 'Something went wrong.',
                'errors'  => null,
            ],
        ], 500);
    }
});

})->create();
