<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class CustomResetPassword extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * El token para resetear la contraseña.
     */
    public string $token;

    /**
     * Crear una nueva instancia de notificación.
     */
    public function __construct(string $token)
    {
        $this->token = $token;
    }

    /**
     * Canales de entrega de la notificación.
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Construcción del email.
     */
    public function toMail(object $notifiable): MailMessage
    {
        // URL de restablecimiento personalizada
        $url = config('app.frontend_url') . '/reestablecer-contrasena/' . $this->token .
       '?email=' . urlencode($notifiable->getEmailForPasswordReset());


        return (new MailMessage)
            ->subject('Reestablecer tu contraseña 🔑')
            ->greeting('Hola ' . $notifiable->name . ' 👋')
            ->line('Recibiste este correo porque solicitaste reestablecer tu contraseña.')
            ->action('Reestablecer Contraseña', $url)
            ->line('Si no realizaste esta solicitud, ignora este mensaje. Tu contraseña seguirá siendo segura.');
    }

    /**
     * Representación como array (opcional, para notificaciones en BD).
     */
    public function toArray(object $notifiable): array
    {
        return [];
    }
}
