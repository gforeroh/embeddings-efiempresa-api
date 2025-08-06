<?php

namespace App\Classes;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ApiResponseClass
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public static function rollback($e, $message = '¡Algo salió mal! Proceso no completado.')
    {
        DB::rollback();
        self::throw($e, $message);
    }

    public static function throw($e, $message = '¡Algo salió mal! Proceso no completado.')
    {
        // Log::info($e);
        // throw new HttpResponseException(response()->json(['success' => false, 'message' => $message, 'error' => $e->getMessage()]));

        // Registro del error
        Log::error($e);

        // Determinar tipo de excepción
        if ($e instanceof ModelNotFoundException) {
            $message = 'Registro no encontrado !ups.';
            $statusCode = Response::HTTP_NOT_FOUND; // 404
        } elseif ($e instanceof QueryException) {
            $message = 'Error en la consulta a la base de datos.';
            $statusCode = Response::HTTP_CONFLICT; // 409
        } elseif ($e instanceof HttpException) {
            $statusCode = $e->getStatusCode();
        } else {
            $statusCode = 500;
        }

        // Respuesta JSON controlada
        throw new HttpResponseException(
            response()->json([
                'status' => false,
                'message' => $message,
                'error' => config('app.debug') ? $e->getMessage() : 'Error interno del servidor.'
            ], $statusCode)
        );
    }

    public static function sendResponse($result, $message, $code = 200)
    {
        $response = [
            'status' => true,
            'data'    => $result,
            'message' => $message
        ];

        // if (!empty($message)) {
        //     $response['message'] = $message;
        // }

        return response()->json($response, $code);
    }

    public static function authResponse($status, $message, $accessToken, $refreshToken, $expiresInMins, $user = [], $code = 200)
    {
        return response()->json([
            "status" => $status,
            "message" => $message,
            "accessToken" => $accessToken,
            "refreshToken" => $refreshToken,
            "expiresInMins" => $expiresInMins,
            "user" => $user,
        ], $code);
    }

    public static function authFailResponse($status, $message, $data = [], $code = 200)
    {
        return response()->json([
            "status" => $status,
            "message" => $message,
            "data" => $data,
        ], $code);
    }

    public static function refreshTokenResponse($status, $message, $refreshToken, $type, $expiresInMins, $user = [], $code = 200)
    {
        return response()->json([
            'status' => $status,
            'message' => $message,
            'refreshToken' => $refreshToken,
            'type' => $type,
            'expiresInMins' => $expiresInMins,
            'user' => $user,
        ], $code);
    }
}
