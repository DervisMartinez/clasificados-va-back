<?php

namespace App\Filament\Widgets;

use App\Models\Clasificado;
use Filament\Widgets\ChartWidget;

class ClasificadosStateChart extends ChartWidget
{
  protected static ?string $heading = 'Clasificados por estado';

    protected function getData(): array
    {
        // Contamos clasificados agrupados por estado
        $data = Clasificado::query()
            ->selectRaw('state, COUNT(*) as total')
            ->groupBy('state')
            ->pluck('total', 'state');


        $labels = $data->keys()->map(fn($sate) => match ($sate) {
            'pending' => 'Pendientes',
            'approved' => 'Aprobados',
            'rejected' => 'Rechazados',
            default => ucfirst($sate),
        });

        return [
            'datasets' => [
                [
                    'label' => 'Clasificados',
                    'data' => $data->values(),
                    'backgroundColor' => [
                        '#36A2EB', // azul
                        '#FF6384', // rojo
                        '#FFCE56', // amarillo
                        '#4BC0C0', // verde agua
                        '#9966FF', // morado
                    ],
                ],
            ],
            'labels' => $labels,
        ];
    }

    public function getColumnSpan(): int|string|array
    {
        return 1;
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'ticks' => [
                        'precision' => 0, // Forzar enteros
                        'stepSize' => 1,
                    ],
                ],
            ],
        ];
    }
}
