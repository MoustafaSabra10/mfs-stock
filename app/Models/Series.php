<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Series extends Model
{
    protected $fillable = [
        'name',
        'sizes',
        'pieces_per_pack',
    ];

    public function productSeries(): HasMany
    {
        return $this->hasMany(ProductSeries::class);
    }
}
