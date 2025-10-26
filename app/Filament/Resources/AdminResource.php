<?php

namespace App\Filament\Resources;

use Dom\Text;
use Filament\Forms;
use Filament\Tables;
use App\Models\Admin;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Fieldset;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\AdminResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\AdminResource\RelationManagers;

class AdminResource extends Resource
{
    protected static ?string $model = Admin::class;

    protected static ?string $modelLabel = 'administrador';
    protected static ?string $pluralModelLabel = 'administradores/Operadores';
    protected static ?string $slug = 'administradores';
    protected static ?string $navigationGroup = 'Administración';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

public static function form(Form $form): Form
{
    return $form
        ->schema([
            Fieldset::make('Datos personales')
                ->schema([
                    TextInput::make('name')
                        ->label('Nombres')
                        ->required()
                        ->minLength(3)
                        ->maxLength(100)
                        ->columnSpan(1),

                    TextInput::make('last_name')
                        ->label('Apellidos')
                        ->required()
                        ->minLength(3)
                        ->maxLength(100)
                        ->columnSpan(1),

                    TextInput::make('document')
                        ->label('Cédula')
                        ->prefix('V')
                        ->required()
                        ->numeric()
                        ->rules(['regex:/^[0-9]+$/','digits_between:6,10']) // entre 6 y 10 dígitos
                        ->unique(ignoreRecord: true) // único en la tabla
                        ->columnSpan(1),

                    TextInput::make('email')
                        ->label('Email')
                        ->email()
                        ->required()
                        ->unique(ignoreRecord: true) // único en la tabla
                        ->maxLength(150)
                        ->columnSpan(1),
                ])->columns(2),

            Fieldset::make('Seguridad')
                ->schema([
                    TextInput::make('password')
                        ->label('Contraseña')
                        ->password()
                        ->required(fn ($livewire, $record) => !$record) // obligatorio solo al crear
                        ->minLength(8)
                        ->same('password_confirmation') // debe coincidir
                        ->dehydrateStateUsing(
                            fn ($state) => filled($state) ? bcrypt($state) : null
                        ) // encriptar solo si hay valor
                        ->dehydrated(fn ($state) => filled($state)), // no sobrescribe si está vacío en edición

                    TextInput::make('password_confirmation')
                        ->label('Confirmación de contraseña')
                        ->password()
                        ->required(fn ($livewire, $record) => !$record),

                    Select::make('role')
                        ->label('Rol')
                        ->options([
                            'admin' => 'Administrador',
                            'operator' => 'Operador',
                        ])
                        ->default('operator')
                        ->required(),
                ])->columns(1),
        ]);
}



    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nombres')->searchable(),
                TextColumn::make('last_name')->label('Apellidos')->searchable(),
                TextColumn::make('role')->label('Rol')->searchable()
                    ->badge()
                    ->colors([
                        'danger' => fn($record) => $record->role === 'admin',
                        'primary' => fn($record) => $record->role === 'operator',
                    ]),
                TextColumn::make('email')->label('Email')->searchable(),
                TextColumn::make('document')->label('Cédula')->prefix('V')->searchable(),
                TextColumn::make('created_at')->label('Fecha de registro')->dateTime('d/m/Y'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAdmins::route('/'),
            'create' => Pages\CreateAdmin::route('/create'),
            'edit' => Pages\EditAdmin::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        $admin = auth()->guard('admin')->user();
        return $admin && $admin->role === 'admin';
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->orderByRaw("CASE role WHEN 'admin' THEN 1 ELSE 2 END ASC")
            ->orderBy('created_at', 'desc');
    }
}
