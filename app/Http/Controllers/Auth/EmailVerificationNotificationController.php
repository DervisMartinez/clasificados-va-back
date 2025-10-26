<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{

    /**
     * Send a new email verification notification.
     */
   public function store(Request $request): JsonResponse
{
    if ($request->user()->hasVerifiedEmail()) {
        return response()->json([
            'status' => 'already-verified',
            'message' => 'Tu correo ya está verificado.',
            'notification' => [
                'title' => 'Correo ya verificado ✅',
                'body'  => 'Tu dirección de correo electrónico ya fue verificada anteriormente.',
                'type'  => 'info',
            ],
        ]);
    }

    $request->user()->sendEmailVerificationNotification();

    return response()->json([
        'status' => 'verification-link-sent',
        'message' => 'Se ha enviado un nuevo enlace de verificación a tu correo.',
        'notification' => [
            'title' => 'Enlace enviado 📩',
            'body'  => 'Hemos enviado un nuevo enlace de verificación a tu correo electrónico.',
            'type'  => 'success',
        ],
    ]);
}

}
