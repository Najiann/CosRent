<?php

namespace App\Filament\Resources\Costumes\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CostumeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_kostum')
                    ->required(),
                TextInput::make('karakter')
                    ->required(),
                TextInput::make('ukuran')
                    ->required(),
                TextInput::make('harga_sewa')
                    ->required()
                    ->numeric(),
                TextInput::make('deskripsi')
                    ->required()
                    ->maxLength(255),   
                FileUpload::make('image')
                    ->image()
                    ->disk('public')
                    ->directory('costumes')
                    ->visibility('public')
                    ->required(),
            ]);
    }
}
