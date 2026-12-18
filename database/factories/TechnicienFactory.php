<?php

namespace Database\Factories;

use App\Models\Technicien;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Technicien>
 */
class TechnicienFactory extends Factory
{
    protected $model = Technicien::class;

    public function definition(): array
    {
        return [
            'nom' => mb_strtoupper(fake()->lastName()),
            'prenom' => fake()->firstName(),
            'specialite' => fake()->randomElement(['Mécanique générale', 'Électricité automobile', 'Diagnostic']),
        ];
    }
}
