<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class BaseApiController extends Controller
{
    /**
     * Menentukan koneksi database berdasarkan cabang.
     */
    protected function getConnection(int $cabangId): string
    {
        return match ($cabangId) {
            1 => 'pgsql_cabang1',
            2 => 'pgsql_cabang2',
            3 => 'pgsql_cabang3',
            default => abort(404, 'Cabang tidak ditemukan.')
        };
    }

    /**
     * Response sukses.
     */
    protected function successResponse(
        $data = null,
        string $message = 'Berhasil',
        int $code = 200
    ): JsonResponse {

        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => $data
        ], $code);
    }

    /**
     * Response gagal.
     */
    protected function errorResponse(
        string $message = 'Terjadi Kesalahan',
        int $code = 400
    ): JsonResponse {

        return response()->json([
            'success' => false,
            'message' => $message
        ], $code);
    }
}
