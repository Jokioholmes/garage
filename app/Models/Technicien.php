<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Technicien extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'prenom',
        'specialite',
    ];

    public function reparations(): HasMany
    {
        return $this->hasMany(Reparation::class);
    }

    public function getNomCompletAttribute(): string
    {
        return trim("{$this->prenom} {$this->nom}");
    }

    public function getInitialesAttribute(): string
    {
        return mb_strtoupper(
            mb_substr((string) $this->prenom, 0, 1).mb_substr((string) $this->nom, 0, 1)
        );
    }
}
