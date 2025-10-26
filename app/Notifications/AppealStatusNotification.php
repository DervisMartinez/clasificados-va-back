<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class AppealStatusNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $status;
    protected $clasificado;

    public function __construct(string $status, $clasificado)
    {
        $this->status = $status;
        $this->clasificado = $clasificado;
    }

    public function via(object $notifiable): array
    {
        // Puedes mandar por email, database o broadcast
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        if ($this->status === 'approved') {
            return (new MailMessage)
                ->subject('Tu apelación fue aprobada 🎉')
                ->line('Buenas noticias, tu apelación fue aprobada.')
                ->line('Tu clasificado ahora está nuevamente en revisión para publicarse:')
                ->line($this->clasificado->title)
                ->action('Ver clasificado', url('/clasificados/'.$this->clasificado->id));
        }

        return (new MailMessage)
            ->subject('Tu apelación fue rechazada ❌')
            ->line('Lamentablemente tu apelación fue rechazada.')
            ->line('Clasificado:')
            ->line($this->clasificado->title)
            ->action('Ver clasificado', url('/clasificados/'.$this->clasificado->id));
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'status' => $this->status,
            'clasificado_id' => $this->clasificado->id,
            'title' => $this->clasificado->title,
        ];
    }
}
