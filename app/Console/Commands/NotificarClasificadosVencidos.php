<?php

namespace App\Console\Commands;

use App\Models\Clasificado;
use App\Notifications\ClasificadoVencido;
use Carbon\Carbon;
use Illuminate\Console\Command;

class NotificarClasificadosVencidos extends Command
{
    /**
     * Nombre y firma del comando.
     *
     * php artisan app:notificar-clasificados-vencidos
     *
     * @var string
     */
    protected $signature = 'app:notificar-clasificados-vencidos';

    /**
     * Descripción del comando.
     *
     * @var string
     */
    protected $description = 'Notifica a los usuarios cuando sus clasificados ya han vencido';

    /**
     * Ejecutar el comando.
     */
    public function handle(): int
    {
        $hoy = Carbon::now()->startOfDay();

        // Buscamos clasificados cuya fecha de fin sea menor o igual a hoy
        $clasificados = Clasificado::whereDate('date_end', '<', $hoy)
            ->where('date_end', '!=', $hoy) // opcional, para evitar duplicados
            ->get();

        if ($clasificados->isEmpty()) {
            $this->info("No hay clasificados vencidos hoy.");
            return Command::SUCCESS;
        }

        foreach ($clasificados as $clasificado) {
            if ($clasificado->user) {
                // Notificar al usuario
                $clasificado->user->notify(new ClasificadoVencido($clasificado));

                // Cambiar estado del clasificado (opcional, si manejas estados)
                $clasificado->update(['state' => 'expired']);

                $this->info("Notificación enviada a {$clasificado->user->email} (Clasificado: {$clasificado->title})");
            }
        }

        $this->info("Proceso finalizado. Total de clasificados vencidos notificados: " . $clasificados->count());

        return Command::SUCCESS;
    }
}
