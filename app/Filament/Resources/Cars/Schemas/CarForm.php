<?php

namespace App\Filament\Resources\Cars\Schemas;

use App\Enums\Fuel;
use App\Enums\Transmission;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CarForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('category_id')
                ->label('Kategorija')
                ->relationship('category', 'name')
                ->searchable()
                ->preload()
                ->required(),
            TextInput::make('brand')
                ->label('Marka')
                ->required()
                ->maxLength(50),
            TextInput::make('model')
                ->label('Modelis')
                ->required()
                ->maxLength(50),
            TextInput::make('year')
                ->label('Izlaiduma gads')
                ->numeric()
                ->required()
                ->minValue(1990)
                ->maxValue(now()->year + 1),
            TextInput::make('seats')
                ->label('Sēdvietu skaits')
                ->numeric()
                ->required()
                ->minValue(1)
                ->maxValue(9),
            Select::make('transmission')
                ->label('Ātrumkārba')
                ->options(Transmission::class)
                ->required(),
            Select::make('fuel')
                ->label('Degviela')
                ->options(Fuel::class)
                ->required(),
            TextInput::make('price_per_day')
                ->label('Cena par dienu')
                ->numeric()
                ->prefix('€')
                ->minValue(0)
                ->required(),
            FileUpload::make('image_path')
                ->label('Attēls')
                ->image()
                ->disk('public')
                ->directory('cars')
                ->visibility('public')
                ->maxSize(2048),
            Toggle::make('is_available')
                ->label('Pieejams')
                ->default(true),
            Textarea::make('description')
                ->label('Apraksts')
                ->columnSpanFull(),
        ]);
    }
}
