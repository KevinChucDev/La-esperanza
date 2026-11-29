<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable([
    'name',
    'description',
    'category',
    'price',
    'stock',
    'image',
])]
class Product extends Model
{
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
        ];
    }
    public function variants(): HasMany
{
    return $this->hasMany(ProductVariant::class);
}

public function extras(): BelongsToMany
{
    return $this->belongsToMany(Extra::class);
}
}
