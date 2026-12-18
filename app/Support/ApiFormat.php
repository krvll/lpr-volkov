<?php

namespace App\Support;

use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;

class ApiFormat
{
    public static function success(mixed $data, int $status = 200, ?LengthAwarePaginator $paginator = null): JsonResponse
    {
        $meta = self::meta();

        if ($paginator) {
            $meta['pagination'] = [
                'current_page' => $paginator->currentPage(),
                'last_page'    => $paginator->lastPage(),
                'per_page'     => $paginator->perPage(),
                'total'        => $paginator->total(),
            ];
        }

        return response()->json([
            'success' => true,
            'data'    => $data,
            'meta'    => $meta,
        ], $status, [], JSON_UNESCAPED_UNICODE);
    }

    public static function error(string $message, int $status, array $errors = []): JsonResponse
    {
        $body = [
            'success' => false,
            'error'   => ['code' => $status, 'message' => $message],
        ];

        if ($status === 422) {
            $body['errors'] = $errors;
        }

        return response()->json($body, $status, [], JSON_UNESCAPED_UNICODE);
    }

    private static function meta(): array
    {
        return [
            'student' => config('lab.slug'),
            'lesson'  => config('lab.code'),
        ];
    }
}
