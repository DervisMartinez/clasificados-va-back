<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PasswordTokenController extends Controller
{
    /**
     * Verifica si existe un token para el correo dado.
     */
    public function checkToken(Request $request): JsonResponse
    {
        // Validamos que venga un email correcto
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email'    => 'Debes ingresar un correo electrónico válido.',
        ]);

        // Consultamos la tabla
        $exists = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->exists();

        return response()->json([
            'email' => $request->email,
            'has_token' => $exists,
        ]);
    }
}
