<?php

namespace App\Filament\Resources\Cars\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;

class CarsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image_path')
                    ->label('Attēls')
                    ->disk('public'),
                TextColumn::make('brand')
                    ->label('Marka')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('model')
                    ->label('Modelis')
                    ->searchable(),
                TextColumn::make('category.name')
                    ->label('Kategorija')
                    ->sortable(),
                TextColumn::make('price_per_day')
                    ->label('Cena / dienā')
                    ->money('EUR')
                    ->sortable(),
                ToggleColumn::make('is_available')
                    ->label('Pieejams'),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Kategorija')
                    ->relationship('category', 'name'),
                TernaryFilter::make('is_available')
                    ->label('Pieejams'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
