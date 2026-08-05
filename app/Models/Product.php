<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'reference_code',
        'name',
        'sizes',
        'pieces_per_series',
        'cost_per_piece',
        'sell_per_piece',
        'image_path',
        'stock_series',
        'low_stock_threshold',
    ];

    protected $appends = ['total_pieces'];

    public function getTotalPiecesAttribute(): int
    {
        return $this->stock_series * $this->pieces_per_series;
    }

    public function hasLowStock(): bool
    {
        return $this->stock_series <= $this->low_stock_threshold;
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function restockLogs(): HasMany
    {
        return $this->hasMany(RestockLog::class);
    }
}
