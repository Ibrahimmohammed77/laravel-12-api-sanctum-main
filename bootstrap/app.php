<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->api(prepend: [
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        ]);

        $middleware->alias([
            'verified' => \App\Http\Middleware\EnsureEmailIsVerified::class,
        ]);

        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // معالجة خطأ 404 (الصفحة غير موجودة)
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'الصفحة المطلوبة غير موجودة',
                    'error' => 'Not Found',
                    'status_code' => 404,
                    'path' => $request->path(),
                    'method' => $request->method(),
                    'timestamp' => now()->toISOString(),
                ], 404);
            }
        });

        // معالجة خطأ 405 (الطريقة غير مسموحة)
        $exceptions->render(function (MethodNotAllowedHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                $allowedMethods = $e->getHeaders()['Allow'] ?? '';

                return response()->json([
                    'success' => false,
                    'message' => 'طريقة الطلب غير مسموحة لهذا المسار',
                    'error' => 'Method Not Allowed',
                    'status_code' => 405,
                    'allowed_methods' => $allowedMethods,
                    'path' => $request->path(),
                    'method' => $request->method(),
                    'timestamp' => now()->toISOString(),
                ], 405);
            }
        });

        // معالجة أخطاء عامة للـ API
        $exceptions->render(function (Throwable $e, Request $request) {
            if ($request->is('api/*')) {
                $statusCode = method_exists($e, 'getStatusCode')
                    ? $e->getStatusCode()
                    : 500;

                $response = [
                    'success' => false,
                    'message' => 'حدث خطأ في الخادم',
                    'error' => class_basename($e),
                    'status_code' => $statusCode,
                    'timestamp' => now()->toISOString(),
                ];

                // إضافة تفاصيل الخطأ في وضع التطوير
                if (config('app.debug')) {
                    $response['debug'] = [
                        'message' => $e->getMessage(),
                        'file' => $e->getFile(),
                        'line' => $e->getLine(),
                        'trace' => $e->getTrace(),
                    ];
                }

                return response()->json($response, $statusCode);
            }
        });
    })
    ->create();
