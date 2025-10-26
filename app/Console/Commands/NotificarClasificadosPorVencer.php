<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Clasificado;
use App\Notifications\ClasificadoPorVencer;
use Carbon\Carbon;

class NotificarClasificadosPorVencer extends Command
{
    /**
     * Nombre y firma del comando.
     *
     * php artisan app:notificar-clasificados-por-vencer {dias}
     *
     * @var string
     */
    protected $signature = 'app:notificar-clasificados-por-vencer {dias=10}';

    /**
     * Descripción del comando.
     *
     * @var string
     */
    protected $description = 'Notifica a los usuarios cuando sus clasificados están próximos a vencer en X días';

    /**
     * Ejecutar el comando.
     */
    public function handle(): int
    {
        $dias = (int) $this->argument('dias');
        $fechaObjetivo = Carbon::now()->addDays($dias)->startOfDay();

        $clasificados = Clasificado::whereDate('date_end', $fechaObjetivo)->get();

        if ($clasificados->isEmpty()) {
            $this->info("No hay clasificados que venzan en {$dias} días.");
            return Command::SUCCESS;
        }

        foreach ($clasificados as $clasificado) {
            if ($clasificado->user) {
                $clasificado->user->notify(new ClasificadoPorVencer($clasificado, $dias));
                $this->info("✅ Notificación enviada a {$clasificado->user->email} (Clasificado: {$clasificado->title})");
            }
        }

        $this->info("Proceso finalizado. Total de clasificados notificados: " . $clasificados->count());

        return Command::SUCCESS;
    }
}

