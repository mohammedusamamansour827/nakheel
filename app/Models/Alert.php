<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    protected $fillable = [
        'user_id', 'type', 'purpose',
        'min_price', 'max_price',
        'min_bedrooms', 'min_area',
        'finishing', 'is_active', 'last_notified_at',
    ];

    protected $casts = [
        'is_active'        => 'boolean',
        'last_notified_at' => 'datetime',
        'min_price'        => 'decimal:2',
        'max_price'        => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function matches(Property $property): bool
    {
        // Must be active
        if (!$this->is_active) return false;

        // Type check
        if ($this->type !== 'any' && $this->type !== $property->type) {
            return false;
        }

        // Purpose check
        if ($this->purpose !== 'any' && $this->purpose !== $property->purpose) {
            return false;
        }

        // Min price check
        if ($this->min_price && $property->price < $this->min_price) {
            return false;
        }

        // Max price check
        if ($this->max_price && $property->price > $this->max_price) {
            return false;
        }

        // Bedrooms check
        if ($this->min_bedrooms && $property->bedrooms < $this->min_bedrooms) {
            return false;
        }

        // Area check
        if ($this->min_area && $property->area < $this->min_area) {
            return false;
        }

        // Finishing check
        if ($this->finishing && $this->finishing !== 'any' && $this->finishing !== $property->finishing) {
            return false;
        }

        return true;
    }
}