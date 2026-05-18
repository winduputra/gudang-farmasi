<?php

namespace App\Filament\Resources\GoodsReceipts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GoodsReceiptsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('receipt_number')->label('Nomor')->searchable()->sortable(),
                TextColumn::make('receipt_date')->label('Tanggal Masuk')->date('d/m/Y')->sortable(),
                TextColumn::make('source')->label('Supplier/Sumber')->searchable(),
                TextColumn::make('creator.name')->label('Petugas')->searchable(),
                TextColumn::make('total_quantity')->label('Total Barang'),
            ])
            ->filters([
                //
            ])
            ->recordActions([])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->visible(fn (): bool => auth()->user()?->isAdminGudang() ?? false),
                ]),
            ]);
    }
}
