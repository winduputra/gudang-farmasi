<?php

namespace App\Filament\Resources\Items\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Barang')
                    ->required()
                    ->maxLength(255),
                TextInput::make('unit')
                    ->label('Satuan')
                    ->required()
                    ->maxLength(50),
                Select::make('category')
                    ->label('Kategori Barang')
                    ->options([
                        'PKD' => 'PKD',
                        'Program' => 'Program',
                        'Provinsi' => 'Provinsi',
                    ])
                    ->required(),
                TextInput::make('default_price')
                    ->label('Harga Default')
                    ->numeric()
                    ->default(0)
                    ->required(),
                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
            ]);
    }
}
