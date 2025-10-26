<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ClasificadoPorVencer extends Notification implements ShouldQueue
{
    use Queueable;

    protected $clasificado;
    protected $dias;

    public function __construct($clasificado, $dias)
    {
        $this->clasificado = $clasificado;
        $this->dias = $dias;
    }

    public function via($notifiable)
    {
        return ['mail', 'database']; // correo y notificaciones en BD
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject("Tu clasificado vencerá en {$this->dias} días")
            ->line("El clasificado **{$this->clasificado->title}** está por vencer.")
            ->line("Fecha de vencimiento: " . $this->clasificado->date_end->format('d/m/Y'))
            ->action('Renovar ahora', url("/clasificados/{$this->clasificado->id}/renovar"))
            ->line('¡No dejes que tu anuncio expire!');
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => "Clasificado por vencer",
            'body'  => "El clasificado '{$this->clasificado->title}' vencerá en {$this->dias} días.",
            'type'  => 'warning',
            'clasificado_id' => $this->clasificado->id,
        ];
    }
}
