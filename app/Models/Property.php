<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Property extends Model
{
    use HasFactory, SoftDeletes, HasSlug;

    protected $fillable = [
        'user_id', 'title', 'title_en', 'slug', 'description', 'description_en',
        'type', 'purpose', 'status', 'price', 'price_type', 'area',
        'bedrooms', 'bathrooms', 'floor', 'total_floors',
        'finishing', 'furnished', 'age_years',
        'has_garden', 'has_roof', 'has_elevator', 'has_parking',
        'has_security', 'has_club_access', 'has_pool', 'has_gym',
        'has_balcony', 'has_storage',
        'contact_name', 'contact_phone', 'contact_whatsapp',
        'meta_title', 'meta_description',
        'is_featured', 'is_active', 'is_verified', 'featured_until',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'area' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'is_verified' => 'boolean',
        'has_garden' => 'boolean',
        'has_roof' => 'boolean',
        'has_elevator' => 'boolean',
        'has_parking' => 'boolean',
        'has_security' => 'boolean',
        'has_club_access' => 'boolean',
        'has_pool' => 'boolean',
        'has_gym' => 'boolean',
        'has_balcony' => 'boolean',
        'has_storage' => 'boolean',
        'featured_until' => 'datetime',
    ];

    // ── Slug ──
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug')
            ->slugsShouldBeNoLongerThan(80);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // ── Relationships ──
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function images()
    {
        return $this->hasMany(PropertyImage::class)->orderBy('sort_order');
    }

    public function primaryImage()
    {
        return $this->hasOne(PropertyImage::class)->where('is_primary', true);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function views()
    {
        return $this->hasMany(PropertyView::class);
    }

    // ── Accessors ──
    public function getPriceFormattedAttribute(): string
    {
        return number_format($this->price, 0, '.', ',') . ' ج.م';
    }

    public function getPricePerMeterAttribute(): float
    {
        if ($this->area > 0) {
            return round($this->price / $this->area);
        }
        return 0;
    }

    public function getTypeArabicAttribute(): string
    {
        return match($this->type) {
            'apartment'  => 'شقة',
            'villa'      => 'فيلا',
            'duplex'     => 'دوبلكس',
            'penthouse'  => 'بنت هاوس',
            'studio'     => 'ستوديو',
            'townhouse'  => 'تاون هاوس',
            default      => $this->type,
        };
    }

    public function getPurposeArabicAttribute(): string
    {
        return match($this->purpose) {
            'sale' => 'للبيع',
            'rent' => 'للإيجار',
            default => $this->purpose,
        };
    }

    public function getFinishingArabicAttribute(): string
    {
        return match($this->finishing) {
            'super_lux'     => 'سوبر لوكس',
            'lux'           => 'لوكس',
            'semi_finished' => 'نصف تشطيب',
            'core_shell'    => 'بدون تشطيب',
            default         => $this->finishing,
        };
    }

    public function getFurnishedArabicAttribute(): string
    {
        return match($this->furnished) {
            'furnished'       => 'مفروشة',
            'semi_furnished'  => 'نصف مفروش',
            'unfurnished'     => 'غير مفروشة',
            default           => $this->furnished,
        };
    }

    public function getThumbnailAttribute(): ?string
{
    $primary = $this->images->first(fn($img) => $img->is_primary);
    if ($primary) {
        return asset('storage/' . $primary->path);
    }
    $first = $this->images->first();
    return $first ? asset('storage/' . $first->path) : null;
}

    // ── Scopes ──
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->where('status', 'available');
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeForSale(Builder $query): Builder
    {
        return $query->where('purpose', 'sale');
    }

    public function scopeForRent(Builder $query): Builder
    {
        return $query->where('purpose', 'rent');
    }

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when(!empty($filters['purpose']), fn($q) => $q->where('purpose', $filters['purpose']))
            ->when(!empty($filters['type']), fn($q) => $q->where('type', $filters['type']))
            ->when(!empty($filters['bedrooms']), fn($q) => $q->where('bedrooms', $filters['bedrooms']))
            ->when(!empty($filters['min_price']), fn($q) => $q->where('price', '>=', $filters['min_price']))
            ->when(!empty($filters['max_price']), fn($q) => $q->where('price', '<=', $filters['max_price']))
            ->when(!empty($filters['min_area']), fn($q) => $q->where('area', '>=', $filters['min_area']))
            ->when(!empty($filters['max_area']), fn($q) => $q->where('area', '<=', $filters['max_area']))
            ->when(!empty($filters['finishing']), fn($q) => $q->where('finishing', $filters['finishing']))
            ->when(!empty($filters['furnished']), fn($q) => $q->where('furnished', $filters['furnished']));
    }

    // ── Helpers ──
    public function isFavoritedBy(?User $user): bool
    {
        if (!$user) return false;
        return $this->favorites()->where('user_id', $user->id)->exists();
    }

    public function incrementViews(): void
    {
        $this->increment('views_count');
    }
}
