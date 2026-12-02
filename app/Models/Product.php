<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = ['category_id', 'name', 'description', 'price', 'stock', 'is_available', 'is_featured'];

    protected $attributes = ['is_available' => true, 'is_featured' => false, 'stock' => 0];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'stock' => 'integer',
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function scopeOrderable(Builder $query): void
    {
        $query->where('is_available', true)->where('stock', '>', 0);
    }

    public function isOrderable(): bool
    {
        return ! $this->trashed() && $this->is_available && $this->stock > 0;
    }

    public function imageUrl(): ?string
    {
        $image = $this->images->first();

        return $image ? Storage::url($image->path) : null;
    }
}
