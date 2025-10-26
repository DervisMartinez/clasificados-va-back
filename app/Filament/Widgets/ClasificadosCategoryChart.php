<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use Filament\Widgets\ChartWidget;

class ClasificadosCategoryChart extends ChartWidget
{
     protected static ?string $heading = 'Clasificados por categoría';

    protected function getData(): array
    {
        // Contar los clasificados en cada categoría
        $data = Category::withCount('clasificados')->get();

        return [
            'datasets' => [
                [
                    'label' => 'Clasificados',
                    'data' => $data->pluck('clasificados_count'),
                    'backgroundColor' => [
                        '#36A2EB', // azul
                        '#FF6384', // rojo
                        '#FFCE56', // amarillo
                        '#4BC0C0', // verde agua
                        '#9966FF', // morado
                        '#FF9F40', // naranja
                    ],
                ],
            ],
            'labels' => $data->pluck('name'),
        ];
    }

    public function getColumnSpan(): int|string|array
    {
        return 1;
    }

    protected function getType(): string
    {
        return 'doughnut';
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
