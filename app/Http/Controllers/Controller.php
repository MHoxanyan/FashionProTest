<?php

namespace App\Http\Controllers;

use Illuminate\Pagination\LengthAwarePaginator;

abstract class Controller
{
    protected $service;

    protected function jsonResponse(
        mixed $data = null,
        int $status = 200,
        bool $success = true,
        ?array $additional = null
    ): \Illuminate\Http\JsonResponse {

        $resp = [
            'data' => $data,
            'success' => $success,
        ];

        if ($additional) {
            $resp = array_merge($resp, ['pagination' => $additional]);
        }
        return response()->json($resp, $status);
    }

}
