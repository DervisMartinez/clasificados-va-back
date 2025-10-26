<?php

namespace App\Notifications;

use App\Models\Clasificado;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ClasificadoAprobado extends Notification implements ShouldQueue
{
    use Queueable;

    protected $clasificado;

    public function __construct(Clasificado $clasificado)
    {
        $this->clasificado = $clasificado;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = config('app.frontend_url') . "/clasificado/{$this->clasificado->slug}";

        return (new MailMessage)
            ->subject('Tu anuncio ha sido aprobado para emisión')
            ->greeting("Hola {$notifiable->name},")
            ->line("Tu contenido **{$this->clasificado->title}** ha sido revisado y aprobado para su difusión en los clasificados de Radio América.")
            ->line("Fecha de activación: {$this->clasificado->date_start?->format('d/m/Y')}")
            ->action('Ver mi anuncio', $url)
            ->line("Gracias por confiar en nosotros.")
            ->salutation('Radio América, la onda de la alegría 🎶');
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'clasificado_id' => $this->clasificado->id,
            'title'          => $this->clasificado->title,
            'status'         => 'approved',
            'message'        => "Tu clasificado '{$this->clasificado->title}' ha sido aprobado y ya está visible en la plataforma.",
            'action_url'     => config('app.frontend_url') . "/clasificado/{$this->clasificado->slug}",
            'activated_at'   => $this->clasificado->date_start,
        ];
    }
}
