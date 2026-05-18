<?php

namespace App\Services;

use App\Models\Distribution;
use App\Models\StockBatch;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;

class DistributionService
{
    /**
     * @param  array<int, array<string, mixed>>  $lines
     */
    public function create(array $data, array $lines): Distribution
    {
        return DB::transaction(function () use ($data, $lines): Distribution {
            $distribution = Distribution::create($data);

            foreach ($lines as $line) {
                $quantity = (int) $line['quantity'];
                $batch = StockBatch::query()->with('item')->lockForUpdate()->findOrFail($line['stock_batch_id']);

                if ($batch->quantity < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => "Stok batch {$batch->batch_number} tidak cukup. Sisa stok: {$batch->quantity}.",
                    ]);
                }

                $batch->decrement('quantity', $quantity);

                $distribution->items()->create([
                    'item_id' => $batch->item_id,
                    'stock_batch_id' => $batch->id,
                    'category' => $batch->category,
                    'quantity' => $quantity,
                    'unit' => $batch->unit,
                    'price' => $batch->price,
                    'batch_number' => $batch->batch_number,
                    'expiry_date' => $batch->expiry_date,
                    'notes' => $line['notes'] ?? null,
                ]);
            }

            return $distribution;
        });
    }
}
