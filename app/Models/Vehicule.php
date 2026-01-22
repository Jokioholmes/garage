<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Vehicule extends Model
{
    use HasFactory;

    protected $fillable = [
        'immatriculation',
        'marque',
        'modele',
        'couleur',
        'annee',
        'kilometrage',
        'carrosserie',
        'energie',
        'boite',
        'photo'
    ];

    public function reparations(): HasMany
    {
        return $this->hasMany(Reparation::class);
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? Storage::url($this->photo) : null;
    }

       protected static function booted(): void
    {
        static::deleting(function ($vehicule) {
            if ($vehicule->photo) {
                Storage::delete($vehicule->photo);
            }
        });
    }
}