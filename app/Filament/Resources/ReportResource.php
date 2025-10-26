<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Report;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use App\Filament\Resources\ReportResource\Pages;
use Dom\Text;

class ReportResource extends Resource
{
    protected static ?string $model = Report::class;
    protected static ?string $navigationLabel = 'Denuncias';
    protected static ?string $pluralLabel = 'Denuncias';
    protected static ?string $modelLabel = 'Denuncia';

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document';
    protected static ?string $navigationGroup = 'Gestión';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Textarea::make('description'),

                Forms\Components\Select::make('status')
                    ->options([
                        'pending' => 'Pendiente',
                        'resolved' => 'Resuelto',
                    ])
                    ->required(),

                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
            ]);
    }

public static function table(Table $table): Table
{
   return $table
    ->columns([
        TextColumn::make('id')
            ->label('ID')
            ->sortable(),

        TextColumn::make('reason')
            ->label('Motivo')
            ->searchable(),

        TextColumn::make('user.email')
            ->label('Correo del Usuario'),

        TextColumn::make('status')
            ->label('Estado')
            ->badge()
            ->formatStateUsing(fn(string $state): string => match ($state) {
                'pending' => 'Pendiente',
                'resolved' => 'Resuelto',
                default => ucfirst($state),
            })
            ->colors([
                'danger' => 'pending',
                'success' => 'resolved',
            ]),

        Tables\Columns\TextColumn::make('created_at')
            ->label('Fecha de creación')
            ->dateTime('d/m/Y H:i')
            ->sortable(),
    ])
        ->filters([
            Tables\Filters\SelectFilter::make('status')->options([
                'pending' => 'Pendiente',
                'resolved' => 'Resuelto',
            ]),
        ])
        ->actions([  ])
        ->recordAction('ver')
       ->actions([
    Tables\Actions\Action::make('ver')
        ->label('Ver detalle')
        ->icon('heroicon-o-eye')
        ->modalHeading('Detalle del reporte')
        ->modalWidth('lg')
        ->form([
            Forms\Components\TextInput::make('id')
                ->label('ID')
                ->disabled(),

            Forms\Components\TextInput::make('user_email') // 👈 aquí cambio
                ->label('Correo del usuario')
                ->disabled(),

            Forms\Components\Textarea::make('reason')
                ->label('Motivo')
                ->disabled(),

            Forms\Components\Select::make('status')
                ->label('Estado')
                ->options([
                    'pending' => 'Pendiente',
                    'resolved' => 'Resuelto',
                ])
                ->required(),
        ])
        ->fillForm(fn (Report $record) => [
            'id' => $record->id,
            'user_email' => $record->user?->email, // 👈 se llena manualmente
            'reason' => $record->reason,
            'status' => $record->status,
        ])
        ->action(function (Report $record, array $data): void {
            $record->update([
                'status' => $data['status'],
            ]);
        }),
]);
}



    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReports::route('/'),
            'create' => Pages\CreateReport::route('/create'),
            //'edit' => Pages\EditReport::route('/{record}/edit'),
        ];
    }
}
