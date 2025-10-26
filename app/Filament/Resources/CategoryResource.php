<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Filament\Resources\CategoryResource\RelationManagers;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;


class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $modelLabel = 'Categorías';
    protected static ?string $pluralModelLabel = 'Categorías';
    protected static ?string $slug = 'categorias';

    protected static ?string $navigationGroup = 'Clasificados';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Categoría')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Select::make('parent_id')
                    ->label('Categoría principal')
                    ->options(Category::whereNull('parent_id')->pluck('name', 'id'))
                    ->searchable()
                    ->nullable()
                    ->preload()
                    ->hint('Déjar vacío si deseas que sea una categoría principal'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Categoría')
                    ->searchable(),

                Tables\Columns\TextColumn::make('parent.name')
                    ->label('Categoría principal')
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Fecha de creación')
                    ->date(),
            ])
            ->groups([
                Tables\Grouping\Group::make('parent.name')
                    ->label('Categoría principal')
                    ->collapsible(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(fn ($record) => ! $record->is_system),
            ])
            ->bulkActions([
                Tables\Actions\BulkAction::make('deleteSelected')
                    ->label('Eliminar seleccionadas')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(function (Collection $records) {
                        $protegidas = $records->filter(fn (Category $c) => $c->is_system);
                        $eliminables = $records->reject(fn (Category $c) => $c->is_system);

                        $eliminadas = 0;
                        foreach ($eliminables as $cat) {
                            $cat->delete();
                            $eliminadas++;
                        }

                        if ($protegidas->isNotEmpty()) {
                            Notification::make()
                                ->title('Algunas categorías no se eliminaron')
                                ->body('Categorías protegidas: '.$protegidas->pluck('name')->join(', '))
                                ->danger()
                                ->send();
                        }

                        Notification::make()
                            ->title("Se eliminaron {$eliminadas} categorías")
                            ->success()
                            ->send();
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
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }

    /* //Control de acceso a categorías solo para admin
    public static function canViewAny(): bool
    {
        $admin = auth()->guard('admin')->user();
        return $admin && $admin->role === 'admin';
    }
    */
    }
