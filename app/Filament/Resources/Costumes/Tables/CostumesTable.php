<?php

namespace App\Filament\Resources\Costumes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Columns\ImageColumn;

class CostumesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_kostum')
                    ->searchable(),
                TextColumn::make('karakter')
                    ->searchable(),
                TextColumn::make('ukuran')
                    ->searchable(),
                TextColumn::make('harga_sewa')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('deskripsi')
                    ->limit(50),
                ImageColumn::make('image')
                    ->disk('public')
                    ->square()
                    ->size(60)
                    ->label('Foto'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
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
