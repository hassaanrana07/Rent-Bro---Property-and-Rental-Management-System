<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\RedirectAdminToDashboard;
use App\Http\Middleware\ThrottleAuthRequests;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'redirect.admin' => RedirectAdminToDashboard::class,
            'throttle.auth' => ThrottleAuthRequests::class,
        ]);

        $middleware->redirectUsersTo(function () {
            if (request()->is('admin*')) {
                return route('admin.dashboard');
            }

            return route('home');
        });

        $middleware->validateCsrfTokens(except: [
            'newsletter/subscribe',
            'contact/submit',
            'api/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Server-side logging for database query errors with full execution context
        $exceptions->report(function (QueryException $e): void {
            Log::error('Database Query Error: '.$e->getMessage(), [
                'sql' => $e->getSql(),
                'bindings' => $e->getBindings(),
                'code' => $e->getCode(),
                'url' => request()?->fullUrl(),
                'ip' => request()?->ip(),
                'user_id' => auth()->id() ?? auth('admin')->id(),
            ]);
        });

        // Server-side logging for PDO connection errors
        $exceptions->report(function (PDOException $e): void {
            Log::error('Database Connection Error: '.$e->getMessage(), [
                'code' => $e->getCode(),
                'url' => request()?->fullUrl(),
                'ip' => request()?->ip(),
                'user_id' => auth()->id() ?? auth('admin')->id(),
            ]);
        });

        // Intercept and sanitize raw database errors for clients
        $exceptions->render(function (QueryException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'message' => 'A database error occurred while processing your request. Please try again later.',
                ], 500);
            }

            return response()->view('errors.500', [
                'message' => 'A database error occurred while processing your transaction. Our engineering team has been notified.',
            ], 500);
        });

        // Intercept and sanitize database connection errors for clients
        $exceptions->render(function (PDOException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'message' => 'Unable to connect to database services. Please try again later.',
                ], 500);
            }

            return response()->view('errors.500', [
                'message' => 'Unable to connect to database services. Please try again later.',
            ], 500);
        });

        // Global response sanitization shield to prevent information leakage
        $exceptions->respond(function (SymfonyResponse $response, Throwable $e, Request $request) {
            if ($response->getStatusCode() >= 500) {
                if ($request->is('api/*') || $request->expectsJson()) {
                    if ($response instanceof JsonResponse) {
                        $data = $response->getData(true);
                        if (is_array($data)) {
                            $safeMsg = 'An unexpected server error occurred. Please try again later.';
                            if (isset($data['message']) && is_string($data['message'])) {
                                $raw = $data['message'];
                                if (! str_contains($raw, '\\') && ! str_contains($raw, '/') && ! str_contains($raw, 'SQL') && ! str_contains($raw, 'PDO') && ! str_contains($raw, 'Stack trace') && ! str_contains($raw, '.php')) {
                                    $safeMsg = $raw;
                                }
                            }
                            $response->setData(['message' => $safeMsg]);
                        }
                    }
                } else {
                    $content = $response->getContent();
                    if (is_string($content) && (str_contains($content, 'Stack trace:') || str_contains($content, 'SQLSTATE[') || preg_match('/[A-Za-z]:\\\\[^\s<]+/', $content))) {
                        return response()->view('errors.500', [], 500);
                    }
                }
            }

            return $response;
        });
    })->create();
