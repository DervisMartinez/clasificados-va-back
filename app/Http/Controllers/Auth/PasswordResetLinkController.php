<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

class PasswordResetLinkController extends Controller
{
    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email'    => 'Debes ingresar un correo electrónico válido.',
            'email.exists'   => 'No encontramos un usuario con ese correo.',
        ]);

        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status != Password::RESET_LINK_SENT) {
            throw ValidationException::withMessages([
                'status'=>'error',
                'email' => [__($status)],
                'notification' => [
                    'title' => 'Error al enviar el enlace',
                    'body'  => 'No pudimos enviar el enlace de recuperación de contraseña a tu correo. Verifica que el email sea correcto.',
                    'type'  => 'error',
                ],
            ]);
        }

         return response()->json([
            'status' => 'success',
            'message' => __($status),
            'notification' => [
                'title' => 'Correo enviado 📩',
                'body'  => 'Te hemos enviado un enlace de recuperación de contraseña. Revisa tu bandeja de entrada.',
                'type'  => 'success',
            ],
        ]);
    }
}
