<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameProduct extends Model
{
    protected $fillable = [
        'game_id',
        'name',
        'sku',
        'amount_label',
        'price_lkr',
        'cost_lkr',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'price_lkr' => 'decimal:2',
        'cost_lkr' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'LKR '.number_format((float) $this->price_lkr);
    }
}
