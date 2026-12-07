<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    public const CATEGORIES = [
        'bola_susu',
        'lumer_lainnya',
    ];

    public const BADGES = [
        'promo',
        'discount',
        'best_seller',
        'new',
    ];

    public const IMAGE_DISK = 'products';

    public const IMAGE_DIR = 'images/products';

    public const IMAGE_MAX_KB = 1024;

    protected $fillable = [
        'category', 'name', 'name_en', 'slug', 'description_id', 'description_en',
        'price', 'is_signature', 'badge', 'image', 'is_active',
    ];

    protected $casts = [
        'price'        => 'integer',
        'is_signature' => 'boolean',
        'is_active'    => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getDisplayNameAttribute(): string
    {
        if (app()->getLocale() === 'en' && filled($this->name_en)) {
            return (string) $this->name_en;
        }

        return (string) $this->name;
    }

    public function getDescriptionAttribute(): string
    {
        return app()->getLocale() === 'en'
            ? (string) $this->description_en
            : (string) $this->description_id;
    }

    public function getBadgeLabelAttribute(): ?string
    {
        return in_array($this->badge, self::BADGES, true)
            ? __('foodtech.badges.' . $this->badge)
            : null;
    }

    public function getBadgeToneAttribute(): string
    {
        return in_array($this->badge, ['promo', 'discount'], true)
            ? 'hot'
            : 'soft';
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public static function uniqueSlugFor(string $name): string
    {
        $base = Str::limit(Str::slug($name), 100, '') ?: 'produk';
        $slug = $base;

        for ($i = 2; static::where('slug', $slug)->exists(); $i++) {
            $slug = $base . '-' . $i;
        }

        return $slug;
    }

    public function deleteImageFile(): void
    {
        if ($this->image && str_starts_with($this->image, self::IMAGE_DIR . '/')) {
            Storage::disk(self::IMAGE_DISK)->delete(basename($this->image));
        }
    }
}
