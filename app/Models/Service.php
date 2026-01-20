<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Service extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'subtitle',
        'description',
        'features',
        'price_from',
        'price_label',
        'is_popular',
        'icon',
        'color',
        'order',
        'is_active',
    ];

    protected $casts = [
        'features' => 'array',
        'price_from' => 'decimal:2',
        'is_popular' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($service) {
            if (empty($service->slug)) {
                $service->slug = Str::slug($service->name);
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order');
    }

    public function scopePopular($query)
    {
        return $query->where('is_popular', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
