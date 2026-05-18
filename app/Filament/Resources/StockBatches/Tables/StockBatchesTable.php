<?php

namespace App\Filament\Resources\StockBatches\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class StockBatchesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('item.name')->label('Barang')->searchable()->sortable(),
                TextColumn::make('category')->label('Kategori')->badge()->sortable(),
                TextColumn::make('quantity')->label('Stok')->sortable(),
                TextColumn::make('unit')->label('Satuan'),
                TextColumn::make('batch_number')->label('Batch')->searchable()->sortable(),
                TextColumn::make('expiry_date')->label('Kadaluarsa')->date('d/m/Y')->sortable(),
                TextColumn::make('source')->label('Sumber')->searchable(),
            ])
            ->filters([
                SelectFilter::make('category')->label('Kategori')->options([
                    'PKD' => 'PKD',
                    'Program' => 'Program',
                    'Provinsi' => 'Provinsi',
                ]),
                Filter::make('available')->label('Stok tersedia')->query(fn (Builder $query): Builder => $query->where('quantity', '>', 0)),
                Filter::make('near_expiry')->label('Hampir kadaluarsa')->query(fn (Builder $query): Builder => $query->whereBetween('expiry_date', [now(), now()->addMonths(6)])),
            ])
            ->recordActions([
                EditAction::make()->visible(fn (): bool => auth()->user()?->isAdminGudang() ?? false),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->visible(fn (): bool => auth()->user()?->isAdminGudang() ?? false),
                ]),
            ]);
    }
}
