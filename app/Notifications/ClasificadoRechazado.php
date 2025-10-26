<?php

namespace App\Notifications;

use App\Models\Clasificado;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ClasificadoRechazado extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Clasificado $clasificado, public string $reason) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = config('app.frontend_url') . "/clasificados/{$this->clasificado->slug}/editar";

        return (new MailMessage)
            ->subject('Revisión de contenido: ajustes necesarios')
            ->greeting("Hola {$notifiable->name},")
            ->line("Gracias por tu envío. Tras una revisión detallada, hemos detectado elementos que requieren ajustes para cumplir con nuestras políticas editoriales.")
            ->line("Observaciones:")
            ->line("- {$this->reason}")
            ->line("Te invitamos a realizar las correcciones y reenviar el contenido para su aprobación.")
            ->line("Estamos disponibles para orientarte si lo necesitas.")
            ->action('Editar mi clasificado', $url)
            ->salutation("Radio América, la onda de la alegría 🎶\nComprometidos con una comunicación responsable.");
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'clasificado_id' => $this->clasificado->id,
            'title'          => $this->clasificado->title,
            'status'         => 'rejected',
            'reason'         => $this->reason,
            'message'        => "Tu clasificado '{$this->clasificado->title}' fue rechazado. Revisa las observaciones y corrige el contenido.",
            'action_url'     => config('app.frontend_url') . "/clasificados/{$this->clasificado->slug}/editar",
        ];
    }
}
