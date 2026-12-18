<?php

namespace Database\Factories;

use App\Models\Reparation;
use App\Models\Technicien;
use App\Models\Vehicule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reparation>
 */
class ReparationFactory extends Factory
{
    protected $model = Reparation::class;

    public function definition(): array
    {
        return [
            'vehicule_id' => Vehicule::factory(),
            'technicien_id' => Technicien::factory(),
            'date' => fake()->date(),
            'duree_main_oeuvre' => fake()->numberBetween(30, 480),
            'objet_reparation' => fake()->sentence(12),
        ];
    }
}
