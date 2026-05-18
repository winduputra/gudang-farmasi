<?php

namespace App\Filament\Resources\Distributions\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DistributionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sbbk_number')->label('Nomor SBBK')->searchable()->sortable(),
                TextColumn::make('distribution_date')->label('Tanggal')->date('d/m/Y')->sortable(),
                TextColumn::make('destination_type')->label('Jenis')->badge(),
                TextColumn::make('destination_name')->label('Instansi')->searchable(),
                TextColumn::make('creator.name')->label('Petugas')->searchable(),
                TextColumn::make('total_quantity')->label('Total Keluar'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('print_sbbk')
                    ->label('Cetak SBBK')
                    ->url(fn ($record): string => route('documents.sbbk', $record))
                    ->openUrlInNewTab(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->visible(fn (): bool => auth()->user()?->isAdminGudang() ?? false),
                ]),
            ]);
    }
}
