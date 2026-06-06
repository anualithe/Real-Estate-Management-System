<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'property_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'property_code',
        'title',
        'type',
        'price',
        'location',
        'description',
        'bedrooms',
        'bathrooms',
        'size',
        'status',
        'image',
        'latitude',
        'longitude',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
        'bedrooms' => 'integer',
        'bathrooms' => 'integer',
        'size' => 'float',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    /**
     * Get the transactions for the property.
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'property_id', 'property_id');
    }

    /**
     * Get the gallery images for the property.
     */
    public function gallery()
    {
        return $this->hasMany(PropertyImage::class, 'property_id', 'property_id')->orderBy('sort_order');
    }

    /**
     * Check if the property has a primary image.
     */
    public function getPrimaryImageAttribute(): string
    {
        $first = $this->gallery()->first();
        if ($first) {
            return $first->image_url;
        }
        if ($this->image) {
            return asset('storage/properties/' . $this->image);
        }
        return asset('images/no-image.svg');
    }

    /**
     * Scope a query to only include available properties.
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', 'Available');
    }

    /**
     * Scope a query to only include sold properties.
     */
    public function scopeSold($query)
    {
        return $query->where('status', 'Sold');
    }

    /**
     * Scope a query to only include rented properties.
     */
    public function scopeRented($query)
    {
        return $query->where('status', 'Rented');
    }

    /**
     * Scope a query to filter by type.
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope a query to filter by price range.
     */
    public function scopePriceRange($query, $min, $max)
    {
        return $query->whereBetween('price', [$min, $max]);
    }

    /**
     * Get the image URL.
     */
    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            return asset('storage/properties/' . $this->image);
        }

        return asset('images/no-image.svg');
    }

    /**
     * Get the formatted price attribute.
     */
    public function getFormattedPriceAttribute(): string
    {
        return 'RWF ' . number_format($this->price, 0, '.', ',');
    }
}
