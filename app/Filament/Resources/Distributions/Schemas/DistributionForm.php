<?php

namespace App\Filament\Resources\Distributions\Schemas;

use App\Models\StockBatch;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DistributionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('sbbk_number')
                    ->label('Nomor SBBK')
                    ->default(fn (): string => 'SBBK-'.now()->format('YmdHis'))
                    ->required()
                    ->maxLength(255),
                DatePicker::make('distribution_date')
                    ->label('Tanggal Distribusi')
                    ->default(now())
                    ->required(),
                Select::make('destination_type')
                    ->label('Jenis Instansi')
                    ->options([
                        'puskesmas' => 'Puskesmas',
                        'P3K' => 'P3K',
                        'dinas_lainnya' => 'Dinas Lainnya',
                    ])
                    ->required(),
                TextInput::make('destination_name')
                    ->label('Instansi Peminta')
                    ->required()
                    ->maxLength(255),
                Hidden::make('created_by')->default(fn (): ?int => auth()->id()),
                Textarea::make('notes')->label('Keterangan')->columnSpanFull(),
                Repeater::make('lines')
                    ->label('Daftar Barang Keluar')
                    ->schema([
                        Select::make('stock_batch_id')
                            ->label('Barang / Batch / Expired')
                            ->options(fn () => StockBatch::query()
                                ->with('item')
                                ->available()
                                ->fefo()
                                ->get()
                                ->mapWithKeys(fn (StockBatch $batch): array => [
                                    $batch->id => $batch->item->name.' | Batch '.$batch->batch_number.' | Exp '.$batch->expiry_date->format('d/m/Y').' | Stok '.$batch->quantity,
                                ]))
                            ->searchable()
                            ->required(),
                        TextInput::make('quantity')
                            ->label('Jumlah')
                            ->numeric()
                            ->minValue(1)
                            ->required(),
                        Textarea::make('notes')->label('Keterangan'),
                    ])
                    ->minItems(1)
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
