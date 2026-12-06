<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

// Remove this file if a Product model already exists (keep the id, name, price and stock columns for checkout).
class Product extends Model
{
    public const ROASTS = ['light' => 'Light roast', 'medium' => 'Medium roast', 'dark' => 'Dark roast'];
    public const LOW_STOCK = 5; // matches the "low stock" threshold on the dashboard

    protected $guarded = [];

    protected $casts = ['is_active' => 'boolean'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? Storage::disk('public')->url($this->image_path) : null;
    }
}
