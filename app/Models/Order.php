<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'game_id',
        'user_game_id',
        'server',
        'item_name',
        'amount',
        'price',
        'payment_method',
        'payment_category',
        'status',
        'qr_code_url',
        'expires_at',
        'customer_email',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'price' => 'decimal:2',
    ];

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function generateOrderNumber(): string
    {
        return 'TXN' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 20));
    }

    public function isExpired(): bool
    {
        return $this->expires_at && now()->greaterThan($this->expires_at);
    }

    public function getTimeRemaining(): array
    {
        if (!$this->expires_at) {
            return ['hours' => 0, 'minutes' => 0, 'seconds' => 0];
        }

        $diff = now()->diff($this->expires_at);
        
        return [
            'hours' => $diff->h,
            'minutes' => $diff->i,
            'seconds' => $diff->s,
        ];
    }
}
