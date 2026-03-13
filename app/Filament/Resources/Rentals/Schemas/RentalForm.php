<?php

namespace App\Filament\Resources\Rentals\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use Carbon\Carbon;

class RentalForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Select::make('customer_id')
                    ->relationship('customer', 'nama')
                    ->required(),

                Select::make('costume_id')
                    ->relationship('costume', 'nama_kostum')
                    ->required(),

                DatePicker::make('tanggal_pinjam')
                    ->required()
                    ->live(),

                TextInput::make('durasi')
                    ->required()
                    ->numeric()
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {

                        if ($get('tanggal_pinjam') && $state) {

                            $tanggalKembali = Carbon::parse($get('tanggal_pinjam'))
                                ->addDays($state);

                            $tanggalReady = $tanggalKembali
                                ->copy()
                                ->addDays(2); // cleaning 2 hari

                            $set('tanggal_kembali', $tanggalKembali);
                            $set('tanggal_ready', $tanggalReady);
                        }
                    }),

                DatePicker::make('tanggal_kembali')
                    ->disabled(),

                DatePicker::make('tanggal_ready')
                    ->disabled(),

                TextInput::make('status')
                    ->default('dipinjam')
                    ->disabled(),

            ]);
    }
}