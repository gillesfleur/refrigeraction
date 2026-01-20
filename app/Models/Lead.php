<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lead extends Model
{
    protected $fillable = [
        'company_name',
        'contact_name',
        'email',
        'phone',
        'industry',
        'surface_area',
        'current_energy_bill',
        'message',
        'source',
        'status',
        'notes',
        'contacted_at',
        'assigned_to',
    ];

    protected $casts = [
        'current_energy_bill' => 'decimal:2',
        'contacted_at' => 'datetime',
    ];

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function scopeNew($query)
    {
        return $query->where('status', 'new');
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function getFormattedEnergyBillAttribute(): string
    {
        if ($this->current_energy_bill) {
            return number_format($this->current_energy_bill, 0, ',', ' ') . ' €';
        }
        return '';
    }

    public static function getStatuses(): array
    {
        return [
            'new' => 'Nouveau',
            'contacted' => 'Contacté',
            'qualified' => 'Qualifié',
            'proposal' => 'Proposition',
            'won' => 'Gagné',
            'lost' => 'Perdu',
        ];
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

    public static function getSources(): array
    {
        return [
            'website' => 'Site web',
            'phone' => 'Téléphone',
            'email' => 'Email',
            'referral' => 'Recommandation',
        ];
    }
}
