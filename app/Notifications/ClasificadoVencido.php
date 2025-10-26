<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Clasificado;

class ClasificadoVencido extends Notification implements ShouldQueue
{
    use Queueable;

    protected $clasificado;

    /**
     * Crear una nueva instancia de notificación.
     */
    public function __construct(Clasificado $clasificado)
    {
        $this->clasificado = $clasificado;
    }

    /**
     * Canales de entrega.
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Representación del correo.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $url = config('app.frontend_url') . "/clasificados/crear";

        return (new MailMessage)
            ->subject('Tu anuncio ha vencido en Radio América')
            ->greeting("Hola {$notifiable->name},")
            ->line("Tu anuncio **{$this->clasificado->title}** ha llegado al final de su periodo de publicación el día {$this->clasificado->date_end?->format('d/m/Y')}.")
            ->line('Recuerda que puedes crear un nuevo clasificado y seguir compartiendo tu mensaje con nuestra comunidad.')
            ->action('Crear nuevo clasificado', $url)
            ->line('Si tienes dudas, contáctanos. Estamos aquí para ayudarte.')
            ->salutation('Radio América, la onda de la alegría 🎶');
    }

    /**
     * Representación en array (para base de datos o API).
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'clasificado_id' => $this->clasificado->id,
            'title'          => $this->clasificado->title,
            'expired_at'     => $this->clasificado->date_end,
            'message'        => "Tu anuncio '{$this->clasificado->title}' ha vencido. Puedes crear un nuevo clasificado.",
            'action_url'     => config('app.frontend_url') . "/clasificados/crear",
        ];
    }
}
