<?php

namespace App\Services;

use App\Models\GoodsReceipt;
use App\Models\Item;
use App\Models\StockBatch;
use Illuminate\Support\Facades\DB;

class GoodsReceiptService
{
    /**
     * @param  array<int, array<string, mixed>>  $lines
     */
    public function create(array $data, array $lines): GoodsReceipt
    {
        return DB::transaction(function () use ($data, $lines): GoodsReceipt {
            $receipt = GoodsReceipt::create($data);

            foreach ($lines as $line) {
                $item = Item::query()->findOrFail($line['item_id']);
                $quantity = (int) $line['quantity'];

                $batch = StockBatch::query()
                    ->where('item_id', $item->id)
                    ->where('batch_number', $line['batch_number'])
                    ->whereDate('expiry_date', $line['expiry_date'])
                    ->lockForUpdate()
                    ->first();

                if ($batch === null) {
                    $batch = StockBatch::create([
                        'item_id' => $item->id,
                        'unit' => $line['unit'] ?? $item->unit,
                        'price' => $line['price'] ?? $item->default_price,
                        'quantity' => 0,
                        'batch_number' => $line['batch_number'],
                        'expiry_date' => $line['expiry_date'],
                        'category' => $line['category'] ?? $item->category,
                        'source' => $data['source'],
                    ]);

                    $batch->refresh();
                }

                $batch->increment('quantity', $quantity);

                $receipt->items()->create([
                    'item_id' => $item->id,
                    'stock_batch_id' => $batch->id,
                    'unit' => $line['unit'] ?? $item->unit,
                    'price' => $line['price'] ?? $item->default_price,
                    'quantity' => $quantity,
                    'batch_number' => $line['batch_number'],
                    'expiry_date' => $line['expiry_date'],
                    'category' => $line['category'] ?? $item->category,
                ]);
            }

            return $receipt;
        });
    }
}
