<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Classes\ApiResponseClass;
use App\Http\Requests\Auth\AuthRequest;
use App\Http\Requests\Auth\StoreAuthRegiterRequest;
use App\Http\Resources\User\UserResource;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(AuthRequest $request)
    {
        $credentials = $request->only('email', 'password');

        try {
            if (! $token = JWTAuth::attempt($credentials)) {
                return ApiResponseClass::authFailResponse(false, 'Credenciales no válidas', [], 401);
            }

            // Get the authenticated user.
            // $user = Auth::user();
            $user = User::find(Auth::id());

            // Recibir expiresInMins desde la solicitud o usar el valor por defecto
            $expiresInMins = $request->input('expires_in_mins', config('jwt.ttl'));

            // Definir la expiración manualmente en los claims
            $customClaims = [
                'role' => $user->role,
                'exp' => now()->addMinutes($expiresInMins)->timestamp
            ];

            // (optional) Attach the role to the token.
            $accessToken = JWTAuth::claims($customClaims)->fromUser($user);
            $refreshToken = JWTAuth::fromUser($user);

            return ApiResponseClass::authResponse(true, 'Acceso confimado', $accessToken, $refreshToken, $expiresInMins, new UserResource($user), 200);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function register(StoreAuthRegiterRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'password_confirmation' => Hash::make($request->password_confirmation),
        ]);

        $token = JWTAuth::fromUser($user);

        return ApiResponseClass::authResponse(true, 'Usuario Registrado correctamente', $token, new UserResource($user), 201);
    }

    public function logout()
    {
        JWTAuth::invalidate(JWTAuth::getToken());

        return response()->json(['message' => 'Successfully logged out']);
    }
}
