<?php

namespace Database\Factories;

use App\Enums\StatutVehicule;
use App\Models\Vehicule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vehicule>
 */
class VehiculeFactory extends Factory
{
    protected $model = Vehicule::class;

    public function definition(): array
    {
        return [
            'immatriculation' => 'TG-'.fake()->unique()->numerify('##-??'),
            'marque' => fake()->randomElement(['Toyota', 'Nissan', 'Hyundai', 'Mitsubishi']),
            'modele' => fake()->randomElement(['Hilux', 'Navara', 'Corolla', 'L200']),
            'status' => StatutVehicule::Disponible->value,
            'couleur' => fake()->safeColorName(),
            'annee' => fake()->numberBetween(2010, 2025),
            'kilometrage' => fake()->numberBetween(10000, 250000),
            'carrosserie' => fake()->randomElement(['Berline', 'Pick-up', 'Fourgon']),
            'energie' => fake()->randomElement(['essence', 'diesel', 'hybride', 'electrique']),
            'boite' => fake()->randomElement(['manuelle', 'automatique']),
        ];
    }

    public function enAtelier(): static
    {
        return $this->state(fn () => ['status' => StatutVehicule::EnReparation->value]);
    }
}
