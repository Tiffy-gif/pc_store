<?php
// app/Models/Product.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'price', 'sale_price',
        'category_id', 'is_active', 'is_best_seller', 'is_new',
        'image_url', 'sales_count',
    ];

    protected $casts = [
        'price'          => 'decimal:2',
        'sale_price'     => 'decimal:2',
        'is_active'      => 'boolean',
        'is_best_seller' => 'boolean',
        'is_new'         => 'boolean',
    ];

    // Auto-generate slug from name
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });
    }

    // ── Relationships ──

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    // ── Accessors ──

    public function getImageUrlAttribute($value): string
    {
        if (!$value) return asset('images/placeholder.png');
        
        // If it's already a full URL (http/https), return it
        if (preg_match('/^https?:\/\//', $value)) {
            return $value;
        }

        // Standardize slashes
        $value = str_replace('\\', '/', $value);

        // Strip 'public/' prefix if it exists
        if (str_contains($value, 'public/')) {
            $value = explode('public/', $value)[1];
        }

        return asset(ltrim($value, '/'));
    }

    public function getDiscountLabelAttribute(): ?string
    {
        if (!$this->sale_price || $this->sale_price >= $this->price) return null;
        $pct = round((1 - $this->sale_price / $this->price) * 100);
        return "{$pct}% OFF";
    }

    // Parse "Key: Value\nKey: Value" description into spec array
    public function getSpecLinesAttribute(): array
    {
        if (!$this->description) return [];
        $lines = [];
        foreach (explode("\n", $this->description) as $line) {
            $line = trim($line);
            if (str_contains($line, ':')) {
                [$key, $val] = array_map('trim', explode(':', $line, 2));
                if ($key && $val) $lines[] = ['key' => $key, 'value' => $val];
            }
        }
        return $lines ?: [['key' => 'Description', 'value' => $this->description]];
    }
}
