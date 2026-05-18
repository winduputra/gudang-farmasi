<?php

namespace App\Filament\Resources\GoodsReceipts\Schemas;

use App\Models\Item;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class GoodsReceiptForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('receipt_number')
                    ->label('Nomor Penerimaan')
                    ->default(fn (): string => 'BM-'.now()->format('YmdHis'))
                    ->required()
                    ->maxLength(255),
                DatePicker::make('receipt_date')
                    ->label('Tanggal Masuk')
                    ->default(now())
                    ->required(),
                TextInput::make('source')
                    ->label('Sumber Barang / Supplier')
                    ->required()
                    ->maxLength(255),
                Hidden::make('created_by')->default(fn (): ?int => auth()->id()),
                Textarea::make('notes')->label('Keterangan')->columnSpanFull(),
                Repeater::make('lines')
                    ->label('Daftar Barang Masuk')
                    ->schema([
                        Select::make('item_id')
                            ->label('Nama Barang')
                            ->options(fn () => Item::query()->where('is_active', true)->orderBy('name')->pluck('name', 'id'))
                            ->searchable()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set): void {
                                $item = Item::query()->find($state);

                                if ($item === null) {
                                    return;
                                }

                                $set('unit', $item->unit);
                                $set('price', $item->default_price);
                                $set('category', $item->category);
                            }),
                        TextInput::make('unit')->label('Satuan')->required()->maxLength(50),
                        TextInput::make('price')->label('Harga')->numeric()->required(),
                        TextInput::make('quantity')->label('Jumlah')->numeric()->minValue(1)->required(),
                        TextInput::make('batch_number')->label('Batch Number')->required()->maxLength(255),
                        DatePicker::make('expiry_date')->label('Tanggal Kadaluarsa')->required(),
                        Select::make('category')->label('Kategori')->options([
                            'PKD' => 'PKD',
                            'Program' => 'Program',
                            'Provinsi' => 'Provinsi',
                        ])->required(),
                    ])
                    ->minItems(1)
                    ->columns(3)
                    ->columnSpanFull(),
            ]);
    }
}
