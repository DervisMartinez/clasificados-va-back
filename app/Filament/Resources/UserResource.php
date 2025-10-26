<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UserResource extends Resource
{
    protected static ?string $model = User::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $modelLabel = 'Usuario';
    protected static ?string $pluralModelLabel = 'Usuarios';
    protected static ?string $navigationGroup = 'Gestión';
    protected static ?string $slug = 'usuarios';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')->label('Nombre')->required(),
                Forms\Components\TextInput::make('last_name')->label('Apellido'),
                Forms\Components\TextInput::make('email')->label('Correo')->email()->required(),
                Forms\Components\TextInput::make('phone_number')->label('Teléfono'),
                Forms\Components\TextInput::make('limit_free_clasificados')
                    ->label('Clasificados gratis')
                    ->numeric()
                    ->default(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Nombre')->searchable(),
                Tables\Columns\TextColumn::make('last_name')->label('Apellido')->searchable(),
                Tables\Columns\TextColumn::make('email')->label('Correo')->searchable(),
                Tables\Columns\TextColumn::make('document')->label('Documento')->searchable(),
                Tables\Columns\TextColumn::make('limit_free_clasificados')
                    ->label('Anuncios gratis')
                    ->sortable(),
                Tables\Columns\TextColumn::make('banRecord')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn($record) => $record->isBanned() ? 'Baneado' : 'Activo')
                    ->colors([
                        'danger' => fn($record) => $record->isBanned(),
                        'success' => fn($record) => !$record->isBanned(),
                    ]),
            ])
            ->actions([
                // Acción para banear / desbanear
                Tables\Actions\Action::make('ban')
                    ->label(fn($record) => $record->isBanned() ? 'Desbanear' : 'Banear')
                    ->icon(fn($record) => $record->isBanned() ? 'heroicon-o-check' : 'heroicon-o-no-symbol')
                    ->color(fn($record) => $record->isBanned() ? 'success' : 'danger')
                    ->requiresConfirmation()
                    ->form(fn($record) => $record->isBanned() ? [] : [
                        Forms\Components\Textarea::make('reason')
                            ->label('Motivo del baneo')
                            ->maxLength(500)
                            ->required(),
                    ])
                    ->action(function ($record, $data) {
                        if ($record->isBanned()) {
                            $record->banRecord()->delete();
                        } else {
                            $record->banRecord()->create([
                                'reason' => $data['reason'] ?? null,
                            ]);
                        }
                    }),

                // Acción para cambiar límite de anuncios
                Tables\Actions\Action::make('setLimit')
                    ->label('Definir límite')
                    ->icon('heroicon-o-adjustments-horizontal')
                    ->color('warning')
                    ->form([
                        Forms\Components\TextInput::make('limit')
                            ->label('Nuevo límite de anuncios')
                            ->numeric()
                            ->minValue(0)
                            ->default(fn($record) => $record->limit_free_clasificados),
                    ])
                    ->action(function ($record, $data) {
                        $record->update([
                            'limit_free_clasificados' => $data['limit'],
                        ]);
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }


    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
        ];
    }
}
