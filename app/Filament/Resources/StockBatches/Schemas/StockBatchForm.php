<?php

namespace App\Filament\Resources\StockBatches\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StockBatchForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('item_id')->label('Barang')->relationship('item', 'name')->disabled(),
                TextInput::make('unit')->label('Satuan')->disabled(),
                TextInput::make('price')->label('Harga')->numeric()->disabled(),
                TextInput::make('quantity')->label('Stok')->numeric()->disabled(),
                TextInput::make('batch_number')->label('Batch Number')->disabled(),
                DatePicker::make('expiry_date')->label('Tanggal Kadaluarsa')->disabled(),
                Select::make('category')->label('Kategori')->options([
                    'PKD' => 'PKD',
                    'Program' => 'Program',
                    'Provinsi' => 'Provinsi',
                ])->disabled(),
                TextInput::make('source')->label('Sumber/Supplier')->disabled(),
            ]);
    }
}
