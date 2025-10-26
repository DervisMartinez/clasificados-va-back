<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class DeletedAccountController extends Controller
{
    /**
     * Elimina la cuenta del usuario autenticado.
     * (Requiere la contraseña actual como confirmación)
     */
    public function destroy(Request $request): JsonResponse
    {
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        $user = $request->user();

        // Verificar contraseña
        if (! Hash::check($request->input('password'), $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Contraseña incorrecta.',
                'notification' => [
                    'title' => 'Error al eliminar cuenta',
                    'body'  => 'La contraseña ingresada no es correcta. Inténtalo de nuevo.',
                    'type'  => 'error',
                ],
            ], 403);
        }

        // Opcional: revocar tokens antes de borrar
        $user->tokens()->delete();

        // Borrar permanentemente
        $user->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Cuenta eliminada permanentemente.',
            'notification' => [
                'title' => 'Cuenta eliminada 🗑️',
                'body'  => 'Tu cuenta ha sido eliminada de forma permanente. Lamentamos verte partir.',
                'type'  => 'success',
            ],
        ]);
    }
}
