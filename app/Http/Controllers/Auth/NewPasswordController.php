<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\Events\PasswordReset;

class NewPasswordController extends Controller
{
    /**
     * Handle an incoming new password request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => [
                'required',
                'confirmed',
                Rules\Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
                    ->uncompromised()
            ],
        ], [
            'token.required' => 'El token de restablecimiento es obligatorio.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email'    => 'Debes ingresar un correo electrónico válido.',
            'password.required'     => 'La nueva contraseña es obligatoria.',
            'password.confirmed'    => 'Las contraseñas no coinciden.',
            'password.min'          => 'La contraseña debe tener al menos 8 caracteres.',
            'password.letters'      => 'La contraseña debe contener al menos una letra.',
            'password.mixed'    => 'La contraseña debe tener mayúsculas y minúsculas.',
            'password.numbers'      => 'La contraseña debe incluir al menos un número.',
            'password.symbols'      => 'La contraseña debe incluir al menos un símbolo.',
            'password.uncompromised' => 'La contraseña aparece en filtraciones conocidas. Usa otra diferente.',
        ]);


        // Intentar resetear la contraseña
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) use ($request) {
                // Actualiza la contraseña y el remember_token
                $user->forceFill([
                    'password' => Hash::make($request->input('password')),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            // Error: token inválido, email no existe, etc.
            throw ValidationException::withMessages([
                'email' => [__($status)],
                'notification' => [
                    'title' => 'Error al restablecer contraseña',
                    'body'  => 'El token es inválido o el correo no coincide. Intenta de nuevo.',
                    'type'  => 'error',
                ],
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => __('passwords.reset'),
            'notification' => [
                'title' => 'Contraseña actualizada 🔑',
                'body'  => 'Tu contraseña ha sido restablecida con éxito. Ya puedes iniciar sesión con tu nueva clave.',
                'type'  => 'success',
            ],
        ]);
    }
}
