<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['sbbk_number', 'distribution_date', 'destination_type', 'destination_name', 'created_by', 'notes'])]
class Distribution extends Model
{
    protected function casts(): array
    {
        return ['distribution_date' => 'date'];
    }

    public function items(): HasMany
    {
        return $this->hasMany(DistributionItem::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getTotalQuantityAttribute(): int
    {
        return (int) $this->items()->sum('quantity');
    }
}
