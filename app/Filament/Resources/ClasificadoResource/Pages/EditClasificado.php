<?php

namespace App\Filament\Resources\ClasificadoResource\Pages;

use App\Filament\Resources\ClasificadoResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditClasificado extends EditRecord
{
    protected static string $resource = ClasificadoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
