<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'game_id',
        'game_product_id',
        'player_id',
        'player_name',
        'verification_token',
        'server',
        'customer_phone',
        'payment_method',
        'payment_ref',
        'amount_lkr',
        'status',
        'paid_at',
        'fulfilled_at',
        'failure_reason',
    ];

    protected $casts = [
        'amount_lkr' => 'decimal:2',
        'paid_at' => 'datetime',
        'fulfilled_at' => 'datetime',
    ];

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(GameProduct::class, 'game_product_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function getFormattedAmountAttribute(): string
    {
        return 'LKR '.number_format((float) $this->amount_lkr);
    }

    public function getStatusLabelAttribute(): string
    {
        return str_replace('_', ' ', ucfirst($this->status));
    }

    public function getProgressStepAttribute(): int
    {
        return match ($this->status) {
            'pending_payment', 'payment_failed' => 1,
            'paid' => 2,
            'processing' => 3,
            'completed' => 4,
            'failed' => 3,
            default => 1,
        };
    }

    public function getRouteKeyName(): string
    {
        return 'order_number';
    }
}
