<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Project extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'client_name',
        'industry',
        'problem',
        'solution',
        'results',
        'savings_amount',
        'savings_percentage',
        'roi_months',
        'images',
        'featured_image',
        'testimonial',
        'testimonial_author',
        'testimonial_position',
        'is_featured',
        'is_published',
        'order',
    ];

    protected $casts = [
        'images' => 'array',
        'savings_amount' => 'decimal:2',
        'savings_percentage' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($project) {
            if (empty($project->slug)) {
                $project->slug = Str::slug($project->title);
            }
        });
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByIndustry($query, string $industry)
    {
        return $query->where('industry', $industry);
    }

    public function getFormattedSavingsAttribute(): string
    {
        if ($this->savings_amount) {
            return number_format($this->savings_amount, 0, ',', ' ') . ' €';
        }
        return '';
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public static function getIndustries(): array
    {
        return [
            'agroalimentaire' => 'Agroalimentaire',
            'logistique' => 'Logistique',
            'pharma' => 'Pharmacie',
            'supermarches' => 'Supermarchés',
            'autre' => 'Autre',
        ];
    }
}
