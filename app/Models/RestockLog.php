<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RestockLog extends Model
{
    protected $fillable = [
        'product_id',
        'series_added',
        'cost_per_piece',
        'notes',
        'restocked_at',
        'arrived',
        'arrived_at',
    ];

    protected $casts = [
        'restocked_at' => 'datetime',
        'arrived_at'   => 'datetime',
        'arrived'      => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }
}
