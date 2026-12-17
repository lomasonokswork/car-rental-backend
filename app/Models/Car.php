<?php

namespace App\Models;

use App\Enums\Fuel;
use App\Enums\Transmission;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Car extends Model
{
    protected $fillable = [
        'category_id', 'brand', 'model', 'year', 'seats',
        'transmission', 'fuel', 'price_per_day',
        'image_path', 'is_available', 'description',
    ];

    protected function casts(): array
    {
        return [
            'transmission' => Transmission::class,
            'fuel' => Fuel::class,
            'is_available' => 'boolean',
            'price_per_day' => 'decimal:2',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}