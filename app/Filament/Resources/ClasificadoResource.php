<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\Clasificado;
use Filament\Resources\Resource;
use Filament\Forms\Components\Fieldset;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\ActionGroup;
use Illuminate\Support\Facades\Response;
use App\Filament\Resources\ClasificadoResource\Pages;
use Filament\Forms\FormsComponent;
use Filament\Infolists\Components\ImageEntry;
use Filament\Tables\Columns\ImageColumn;

class ClasificadoResource extends Resource
{
    protected static ?string $model = Clasificado::class;

    protected static ?string $modelLabel = 'clasificado';
    protected static ?string $pluralModelLabel = 'clasificados';
    protected static ?string $navigationGroup = 'Clasificados';
    protected static ?string $slug = 'clasificados';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Fieldset::make('Información del clasificado')
                    ->schema([

                        Forms\Components\View::make('filament.forms.clasificado-image')
                            ->label('Imagen')
                            ->columnSpanFull(),
                            //->maxWidth(50),


                        Forms\Components\TextInput::make('title')
                            ->label('Título')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\Select::make('state')
                            ->label('Estado')
                            ->options([
                                'approved'  => 'Aprobado',
                                'pending'   => 'Pendiente',
                                'rejected'  => 'Rechazado',
                            ])
                            ->disabled(),

                        Forms\Components\Textarea::make('description')
                            ->label('Descripción')
                            ->required()
                            ->maxLength(65535)
                            ->columnSpanFull()
                            ->rows(5),


                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')

            // 👇 Desactiva URL por defecto y define la acción al clic de la fila
            ->recordUrl(null)
            ->recordAction(fn(Clasificado $record) => $record->state === 'pending' ? 'moderate' : ViewAction::class)

            ->columns([

            ImageColumn::make('photos.0.url')
                ->label('Foto')
                ->size(50)
                ->square()
                ->height(60),


            TextColumn::make('title')
                    ->label('Título')
                    ->searchable()
                    ->limit(40)
                    //->wrap()
                    //->description(fn(Clasificado $record) => $record->description)
                    ->extraAttributes(['class' => 'font-semibold text-gray-800']),

                TextColumn::make('categories.name')
                    ->label('Categorías')
                    ->badge()
                    ->separator(', ')
                    ->colors(['secondary']),

                TextColumn::make('plan.name')
                    ->label('Plan')
                    ->badge()
                    ->color('gray'),

                TextColumn::make('state')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'approved' => 'Aprobado',
                        'pending' => 'Pendiente',
                        'rejected' => 'Rechazado',
                        default => ucfirst($state),
                    })
                    ->colors([
                        'success' => 'approved',
                        'warning' => 'pending',
                        'danger' => 'rejected',
                    ]),

                TextColumn::make('rejected.rejection_reason')
                    ->label('Motivo rechazo')
                    ->toggleable()
                    ->wrap()
                    ->placeholder('—')
                    ->limit(80)
                    ->color('danger'),

                TextColumn::make('user.name')
                    ->label('Usuario')
                    ->description(fn(Clasificado $record) => $record->user->email ?? null)
                    ->searchable()
                    ->icon('heroicon-o-user'),

                TextColumn::make('date_start')
                    ->label('Inicio')
                    ->formatStateUsing(fn($state, $record): string => match (true) {
                        is_null($state) => '—',
                        $record->state !== 'approved' => 'Esperando aprobación',
                        default => $state->format('d/m/Y'),
                    }),

                TextColumn::make('date_end')
                    ->label('Fin')
                    ->formatStateUsing(fn($state, $record): string => match (true) {
                        is_null($state) => '—',
                        $record->state !== 'approved' => 'Esperando aprobación',
                        default => $state->format('d/m/Y'),
                    }),

                TextColumn::make('created_at')
                    ->label('Fecha de creación')
                    ->dateTime('d/m/Y'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('state')
                    ->options([
                        'approved' => 'Aprobado',
                        'pending' => 'Pendiente',
                        'rejected' => 'Rechazado',
                        'expired' => 'Vencido',
                        'canceled' => 'Cancelado',
                        'waiting' => 'Esperando pago',
                        'paid' => 'Pagado',
                    ])
                    ->label('Estado'),

                Tables\Filters\SelectFilter::make('plan')
                    ->relationship('plan', 'name')
                    ->label('Plan'),
            ])
            ->actions(

                ActionGroup::make([
                    ViewAction::make()
                        ->label('Ver')
                        ->icon('heroicon-o-eye'),

                    EditAction::make()
                        ->label('Editar')
                        ->icon('heroicon-o-pencil'),

                    // 👇 Modal unificado de moderación (aprobación/rechazo)
                    Tables\Actions\Action::make('moderate')
                        ->label('Revisar')
                        ->icon('heroicon-o-adjustments-horizontal')
                        ->color('primary')
                        ->visible(fn(Clasificado $record) => $record->state === 'pending')
                        ->modalHeading('Revisión de clasificado')
                        ->modalDescription('Revisa la información y selecciona si quieres aprobar o rechazar.')
                        ->modalIcon('heroicon-o-eye')
                        ->modalWidth('4xl')
                    ->form([
                        Forms\Components\Fieldset::make('Resumen')
                            ->schema([

                                Forms\Components\View::make('filament.forms.clasificado-image')
                                    ->label('Imagen')
                                    ->columnSpanFull(),

                                Forms\Components\Placeholder::make('title')
                                    ->label('Título')
                                    ->content(fn(Clasificado $record) => $record->title),

                                Forms\Components\Placeholder::make('description')
                                    ->label('Descripción')
                                    ->content(fn(Clasificado $record) => $record->description),

                                Forms\Components\Placeholder::make('categories')
                                    ->label('Categorías')
                                    ->content(fn(Clasificado $record) => $record->categories_list),

                                Forms\Components\Placeholder::make('plan')
                                    ->label('Plan')
                                    ->content(fn(Clasificado $record) => $record->plan?->name ?? '—'),

                                Forms\Components\Placeholder::make('user')
                                    ->label('Usuario')
                                    ->content(fn(Clasificado $record) => $record->user?->name . ' · ' . ($record->user?->email ?? '')),
                            ]),
                            //->columns(2),

                            Forms\Components\Select::make('decision')
                                ->label('Decisión')
                                ->options([
                                    'approved' => 'Aprobar',
                                    'rejected' => 'Rechazar',
                                ])
                                ->required()
                                ->reactive(),

                            Forms\Components\Textarea::make('reason')
                                ->label('Motivo del rechazo')
                                ->maxLength(1000)
                                ->rows(4)
                                ->visible(fn(callable $get) => $get('decision') === 'rejected')
                                ->required(fn(callable $get) => $get('decision') === 'rejected'),
                        ])
                        ->modalSubmitActionLabel('Confirmar')
                        ->action(function (Clasificado $record, array $data) {
                            if ($data['decision'] === 'approved') {
                                $record->update(['state' => 'approved']);

                                $record->user->notify(new \App\Notifications\ClasificadoAprobado($record));

                            } elseif ($data['decision'] === 'rejected') {
                                $record->update(['state' => 'rejected']);
                                $record->rejected()->create([
                                    'rejection_reason' => $data['reason'],
                                ]);

                                $record->user->notify(new \App\Notifications\ClasificadoRechazado($record, $data['reason']));
                            }
                        }),

                    Tables\Actions\Action::make('reopen')
                        ->label('Reabrir')
                        ->icon('heroicon-o-arrow-path')
                        ->color('warning')
                        ->visible(fn(Clasificado $record) => $record->state === 'rejected')
                        ->requiresConfirmation()
                        ->action(fn(Clasificado $record) => $record->update(['state' => 'pending'])),
                ])

            )
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListClasificados::route('/'),
            'create' => Pages\CreateClasificado::route('/create'),
            'edit' => Pages\EditClasificado::route('/{record}/edit'),
        ];
    }
}
