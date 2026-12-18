<?php

namespace App\Models;

use App\Enums\StatutVehicule;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Vehicule extends Model
{
    use HasFactory;

    public const ENERGIES = [
        'essence' => 'Essence',
        'diesel' => 'Diesel',
        'hybride' => 'Hybride',
        'electrique' => 'Électrique',
    ];

    public const BOITES = [
        'manuelle' => 'Manuelle',
        'automatique' => 'Automatique',
    ];

    protected $fillable = [
        'immatriculation',
        'marque',
        'modele',
        'status',
        'active_reparation_id',
        'couleur',
        'annee',
        'kilometrage',
        'carrosserie',
        'energie',
        'boite',
        'photo',
    ];

    protected $attributes = [
        'status' => 'disponible',
    ];

    protected function casts(): array
    {
        return [
            'status' => StatutVehicule::class,
            'annee' => 'integer',
            'kilometrage' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function (self $vehicule): void {
            if ($vehicule->photo) {
                Storage::disk('public')->delete($vehicule->photo);
            }
        });
    }

    public function photoUrl(): ?string
    {
        return $this->photo ? Storage::disk('public')->url($this->photo) : null;
    }

    public function reparations(): HasMany
    {
        return $this->hasMany(Reparation::class);
    }

    public function reparationActive(): BelongsTo
    {
        return $this->belongsTo(Reparation::class, 'active_reparation_id');
    }

    public function scopeEnAtelier(Builder $query): Builder
    {
        return $query->where('status', StatutVehicule::EnReparation->value);
    }

    public function estEnAtelier(): bool
    {
        return $this->status === StatutVehicule::EnReparation;
    }

    public function libelleEnergie(): string
    {
        return self::ENERGIES[$this->energie] ?? 'Non renseignée';
    }

    public function libelleBoite(): string
    {
        return self::BOITES[$this->boite] ?? 'Non renseignée';
    }

    public function kilometrageFormate(): string
    {
        return $this->kilometrage === null
            ? 'Non renseigné'
            : number_format($this->kilometrage, 0, ',', ' ').' km';
    }
}
