<?php

namespace App\Filament\Resources\CarModels\Tables;

use App\Models\CarModel;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class CarModelsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('updated_at', 'desc')
            ->columns([
                ImageColumn::make('primaryImage.image_path')
                    ->label('Foto')
                    ->disk('public')
                    ->imageSize(48),
                TextColumn::make('name')
                    ->label('Model Mobil')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'EV' => 'info',
                        'Hybrid' => 'success',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('starting_price')
                    ->label('Harga Mulai')
                    ->money('IDR', decimalPlaces: 0)
                    ->sortable(),
                TextColumn::make('variants_count')
                    ->label('Varian')
                    ->counts('variants')
                    ->sortable(),
                ToggleColumn::make('is_published')
                    ->label('Publish'),
                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Kategori')
                    ->options(CarModel::CATEGORIES),
                TernaryFilter::make('is_published')
                    ->label('Status Publikasi'),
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
