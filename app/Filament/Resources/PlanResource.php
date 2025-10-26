<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PlanResource\Pages;
use App\Filament\Resources\PlanResource\RelationManagers;
use App\Models\Plan;
use Filament\Forms;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PlanResource extends Resource
{
    protected static ?string $model = Plan::class;

    protected static ?string $modelLabel = 'plan';

    protected static ?string $pluralModelLabel = 'planes';

    protected static ?string $slug = 'planes';

    protected static ?string $navigationGroup = 'Clasificados';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

public static function form(Form $form): Form
{
    return $form
        ->schema([
            Fieldset::make('Información del plan')
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->label('Nombre')
                        ->required(),

                    Forms\Components\TextInput::make('limit_words')
                        ->label('Límite de palabras')
                        ->numeric()
                        ->required(),

                    Forms\Components\TextInput::make('number_of_ads')
                        ->label('Número de anuncios')
                        ->numeric()
                        ->nullable(),

                    Forms\Components\TextInput::make('price')
                        ->label('Precio (USD)')
                        ->numeric()
                        ->required(),

                    Forms\Components\TextInput::make('duration')
                        ->label('Duración (días)')
                        ->numeric()
                        ->required(),

                    Forms\Components\Toggle::make('is_active')
                        ->label('Activo')
                        ->default(false)
                        ->reactive()
                        ->rules(function(){
                            return[
                                function($attribute, $value, $fail){
                                    if($value){
                                        $activeCount = Plan::where('is_active', true)->count();
                                        if($activeCount >= 3){
                                            $fail('Solo pueden existir 3 planes activos.');
                                        }
                                    }
                                }
                            ];
                        }),
                ]),

            Fieldset::make('Características del plan')
                ->schema([
                    Forms\Components\Repeater::make('features')
                        ->label('Características')
                        ->schema([
                            Forms\Components\TextInput::make('title')
                                ->label('Título')
                                ->required(),

                            Forms\Components\Textarea::make('description')
                                ->label('Descripción')
                                ->nullable(),

                        ])->columnSpanFull()
                        ->collapsible()
                        ->defaultItems(1)
                        ,
                ]),
        ]);
}


    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Nombre')->searchable(),
                Tables\Columns\TextColumn::make('price')->label('Precio (USD)')->money('usd')->sortable(),
                Tables\Columns\TextColumn::make('duration')->label('Duración (días)')->sortable(),
                Tables\Columns\TextColumn::make('limit_words')->label('Límite de palabras')->sortable(),
                Tables\Columns\TextColumn::make('number_of_ads')
                    ->label('Número de anuncios')
                    ->sortable()
                    ->formatStateUsing(fn($state) => $state ? $state : 'Ilimitado'),

                Tables\Columns\TextColumn::make('features_display')
                    ->label('Características')
                    ->html()
                    ->state(function ($record) {
                        $state = $record->features;

                        if (!is_array($state) || empty($state)) return '—';

                        return collect($state)
                            ->map(function ($f) {
                                $title = e($f['title'] ?? '');
                                $desc  = e($f['description'] ?? '');
                                return $desc !== '' ? "<strong>{$title}</strong>: {$desc}" : "<strong>{$title}</strong>";
                            })
                            ->implode('<br>');
                    })
                    ->wrap(),

                Tables\Columns\IconColumn::make('is_active')->boolean()->label('Activo')->sortable(),
                Tables\Columns\TextColumn::make('created_at')->label('Fecha de creación')->dateTime('d/m/Y')->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPlans::route('/'),
            'create' => Pages\CreatePlan::route('/create'),
            'edit' => Pages\EditPlan::route('/{record}/edit'),
        ];
    }
      public static function canViewAny(): bool
    {
        $admin = auth()->guard('admin')->user();
        return $admin && $admin->role === 'admin';
    }

}
