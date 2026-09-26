<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Support\PublicStorageLink;
use Illuminate\Http\JsonResponse;

class StorageController extends Controller
{
    /** Estado del enlace público (sin login). */
    public function status(): JsonResponse
    {
        return response()->json([
            'data' => PublicStorageLink::status(),
        ]);
    }

    /**
     * Crea directorios y ejecuta storage:link (sin login).
     * Pensado para abrirse desde el navegador: GET /api/storage/link
     */
    public function link(): JsonResponse
    {
        $result = PublicStorageLink::ensure();

        return response()->json([
            'data' => $result,
            'message' => $result['message'],
        ], $result['linked'] ? 200 : 500);
    }
}
