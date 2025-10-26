<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Appeal;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\Clasificado;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Placeholder;
use App\Notifications\AppealStatusNotification;
use App\Filament\Resources\AppealResource\Pages;

class AppealResource extends Resource
{
    protected static ?string $model = Appeal::class;

    protected static ?string $navigationIcon = 'heroicon-o-flag';
    protected static ?string $navigationLabel = 'Apelaciones';
    protected static ?string $navigationGroup = 'Gestión';
    protected static ?string $pluralLabel = 'Apelaciones';

    public static function form(Form $form): Form
    {
        // Formulario que se verá en la página de edición (si se usa)
        return $form
            ->schema([
                Placeholder::make('user_email')
                    ->label('Email del Usuario')
                    ->content(fn ($record) => $record?->user?->email ?? 'N/A'),

                Placeholder::make('clasificado_title')
                    ->label('Clasificado')
                    ->content(fn ($record) => $record?->clasificado?->title ?? 'N/A'),

                Textarea::make('reason')
                    ->label('Motivo')
                    ->disabled(),

                TextInput::make('title')
                    ->label('Título')
                    ->required(),

                Textarea::make('description')
                    ->label('Descripción')
                    ->required(),

                TextInput::make('phone')
                    ->label('Teléfono')
                    ->nullable(),

                Textarea::make('social_links')
                    ->label('Social links (JSON o separador por comas)')
                    ->nullable()
                    ->hint('Puedes enviar JSON (["url1","url2"]) o URLs separadas por coma/line-breaks.'),

                Select::make('status_appeal')
                    ->label('Estado de la apelación')
                    ->options([
                        'pending'  => 'Pendiente',
                        'approved' => 'Aprobada',
                        'rejected' => 'Rechazada',
                    ])
                    ->default('pending')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.email')
                    ->label('Correo del usuario'),

                TextColumn::make('clasificado.title')
                    ->label('Clasificado'),

                Tables\Columns\TextColumn::make('clasificado.categories.name')
                    ->label('Categorías')
                    ->badge()
                    ->separator(', ')
                    ->colors(['secondary']),

                TextColumn::make('reason')
                    ->label('Motivo')
                    ->limit(50),

                TextColumn::make('status_appeal')
                    ->label('Estado')
                    ->badge()
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'approved',
                        'danger'  => 'rejected',
                    ])
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'pending'  => 'Pendiente',
                        'approved' => 'Aprobada',
                        'rejected' => 'Rechazada',
                        default    => ucfirst($state),
                    }),

                TextColumn::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i'),
            ])
            ->actions([
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\Action::make('moderar')
                    ->label('Moderar')
                    ->icon('heroicon-o-check-circle')
                    ->color('primary')
                    ->form([
                        Forms\Components\Textarea::make('reason')
                            ->label('Motivo')
                            ->default(fn (Appeal $record) => $record?->reason)
                            ->disabled(),


                        Forms\Components\TextInput::make('title')
                            ->label('Título')
                            ->default(fn (Appeal $record) => $record?->title)
                            ->disabled(),

                        Forms\Components\TextInput::make('description')
                            ->label('Descripción')
                            ->default(fn (Appeal $record) => $record?->description)
                            ->disabled(),

                        Forms\Components\Textarea::make('description')
                            ->label('Descripción')
                            ->default(fn (Appeal $record) => $record?->description)
                            ->disabled(),

                        Forms\Components\Select::make('decision')
                            ->label('Decisión')
                            ->options([
                                'approved' => 'Aprobar',
                                'rejected' => 'Rechazar',
                            ])
                            ->required(),
                    ])
                    ->action(function (Appeal $record, array $data) {
                        // Actualizar estado de la apelación
                        $record->status = $data['decision'];
                        $record->save();

                        // Obtener clasificado relacionado
                        $clasificado = $record->clasificado;

                        if ($clasificado) {
                            if ($data['decision'] === 'approved') {
                                // Copiar los cambios al clasificado
                                $clasificado->update([
                                    'title'        => $record->title,
                                    'description'  => $record->description,
                                    'social_links' => $record->social_links,
                                    'state'        => 'approved',
                                ]);

                            } elseif ($data['decision'] === 'rejected') {
                                $clasificado->update([
                                    'state' => 'rejected',
                                ]);

                            }
                        }
                        if($data['decision'] === 'rejected'){
                            $record->user->notify(new \App\Notifications\ClasificadoRechazado($clasificado, $data['decision']));
                        } else{
                            $record->user->notify(new \App\Notifications\ClasificadoAprobado($clasificado, $data['decision']));
                        }
                            $record->user->notify(new AppealStatusNotification($data['decision'], $clasificado));


                    })
                    ->modalHeading('Moderar Apelación')
                    ->modalSubmitActionLabel('Guardar'),

            ])
            ->recordAction('moderar')
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAppeals::route('/'),
        ];
    }
}
