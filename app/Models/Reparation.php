<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reparation extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicule_id',
        'technicien_id',
        'date',
        'duree_main_oeuvre',
        'objet_reparation',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'duree_main_oeuvre' => 'integer',
        ];
    }

    public function vehicule(): BelongsTo
    {
        return $this->belongsTo(Vehicule::class);
    }

    public function technicien(): BelongsTo
    {
        return $this->belongsTo(Technicien::class);
    }

    public function dureeFormatee(): string
    {
        if ($this->duree_main_oeuvre === null) {
            return 'Non renseignée';
        }

        return sprintf(
            '%dh %02dm',
            intdiv($this->duree_main_oeuvre, 60),
            $this->duree_main_oeuvre % 60
        );
    }
}
