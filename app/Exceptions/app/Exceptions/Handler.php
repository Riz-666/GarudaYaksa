<?php // app/Exceptions/Handler.php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Auth\AuthenticationException; // Import ini penting
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException; // Import ini
use Throwable;

class Handler extends ExceptionHandler
{
    protected $reportable = [
        //
    ];

    public function register(): void
    {
        // Tangani AuthenticationException
        $this->renderable(function (AuthenticationException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated',
                ], 401);
            }
        });

        // Tambahkan ini untuk menangani Method Not Allowed
        $this->renderable(function (MethodNotAllowedHttpException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Method not allowed for this endpoint.',
                    // Atau cukup: 'message' => $e->getMessage()
                ], 405); // Status 405 Method Not Allowed
            }
        });
    }
}
