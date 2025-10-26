<?php

namespace App\Filament\Resources\CategoryResource\Pages;

use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\CategoryResource;

class EditCategory extends EditRecord
{
    protected static string $resource = CategoryResource::class;

     public function mount($record): void
    {
        parent::mount($record);

        if ($this->record->is_system) {
            Notification::make()
                ->title('Categoría protegida')
                ->body('No puedes editar esta categoría porque está protegida por el sistema.')
                ->warning()
                ->send();

            // Redirigir de vuelta al index sin romper la UI
            $this->redirect($this->getResource()::getUrl('index'));
        }
    }
    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

}
