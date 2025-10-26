<?php

namespace App\Filament\Resources\ClasificadoResource\Pages;

use App\Filament\Resources\ClasificadoResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListClasificados extends ListRecords
{
    protected static string $resource = ClasificadoResource::class;

    protected function getHeaderActions(): array
    {
        return [
          //  Actions\CreateAction::make(), Los administradores no pueden crear clasificados
        ];
    }
}
