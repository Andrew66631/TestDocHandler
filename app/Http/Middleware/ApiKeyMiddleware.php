<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class ApiKeyMiddleware
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        $apiKey = $request->header(
            'X-API-Key'
        );

        if (!$apiKey) {

            return response()->json([
                'status' => 'error',
                'data' => null,
                'errors' => [
                    'API key не передан'
                ],
                'meta' => []
            ], 401);
        }

        if (
            $apiKey !== config(
                'services.api.key'
            )
        ) {

            return response()->json([
                'status' => 'error',
                'data' => null,
                'errors' => [
                    'Некорректный API key'
                ],
                'meta' => []
            ], 401);
        }

        return $next($request);
    }
}