<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Models\BannedUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Auth\LoginRequest;

class AuthenticatedSessionController extends Controller
{
    /**
     * Handle an incoming authentication request (login).
     */


    public function store(LoginRequest $request): JsonResponse
    {
        $request->authenticate();

        $user = User::where('email', $request->input('email'))->firstOrFail();

        if ($user->isBanned()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Usuario baneado: ' . ($user->banRecord->reason ?? 'Sin motivo'),
            ], 403);
        }



        // Inicia sesión con cookies
        //Auth::login($user);

        //Creamos un token de sanctum
        $token = $user->createToken('auth_token')->plainTextToken;

        $minutes = $request->boolean('remember') ? 60 * 24 * 30 : 60 * 24; // 30 días o 1 día

        $user->tokens()->latest()->first()->update([
            'expires_at' => now()->addMinutes($minutes)
        ]);

        // Detectar entorno
        $isLocal = app()->environment('local');

        // Configuración dinámica
        $cookie = cookie(
            'auth_token',
            $token,
            $minutes,
            '/', // path
            $isLocal ? null : '.radioamerica.com.ve', // domain
            true, // secure (solo HTTPS)
            true, // httpOnly
            false, // raw
            $isLocal ? 'Lax' : 'None' // sameSite
        );

        // Laravel automáticamente creará la cookie de sesión
        return response()->json([
            'status'  => 'success',
            'message' => 'Login exitoso',
            'data' => [
                'user' => $user,
                'token'   => $token,
            ],
            'notification' => [
                'title' => 'Bienvenido 👋',
                'body'  => 'Has iniciado sesión correctamente.',
                'type'  => 'success',
            ],
        ])->withCookie($cookie);
    }






    /**
     * Destroy an authenticated session (logout).
     */

    public function destroy(\Illuminate\Http\Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user) {
            // Revoca todos los tokens del usuario (o ajustar para solo el actual)
            Auth::guard('web')->logout($user);
            $user->tokens()->delete();
        }
        // Detectar entorno
        $isLocal = app()->environment('local');

        // Olvidar la cookie
        $forgetCookie = cookie()->forget(
            'auth_token',
            '/', // path
            $isLocal ? null : '.radioamerica.com.ve', // domain
            true, // secure
            true, // httpOnly
            false, // raw
            $isLocal ? 'Lax' : 'None' // sameSite
        );


        return response()->json([
            'status' => 'success',
            'message' => 'Logout exitoso',
            'notification' => [
                'title' => 'Sesión cerrada 👋',
                'body'  => 'Has cerrado sesión correctamente.',
                'type'  => 'info',
            ],
        ])->withCookie($forgetCookie);
    }
}
