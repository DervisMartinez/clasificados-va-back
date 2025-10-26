<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Console\Scheduling\Schedule;
use App\Console\Commands\NotificarClasificadosPorVencer;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Atajo para ejecutar el comando de notificación desde consola
Artisan::command('notificar:clasificados {dias=10}', function ($dias) {
    // Ejecuta el comando real definido en NotificarClasificadosPorVencer
    $this->call(NotificarClasificadosPorVencer::class, [
        'dias' => $dias,
    ]);
})->purpose('Notificar a usuarios cuando sus clasificados están próximos a vencer');


// Programación del comando para que se ejecute automáticamente
/*
app(Schedule::class)->command('app:notificar-clasificados-por-vencer 10')->dailyAt('07:00');
app(Schedule::class)->command('app:notificar-clasificados-por-vencer 5')->dailyAt('07:00');
app(Schedule::class)->command('app:notificar-clasificados-por-vencer 1')->dailyAt('07:00');
*/

// Programación del comando para notificar clasificados vencidos
app(Schedule::class)->command('app:notificar-clasificados-vencidos')->dailyAt('07:00');
