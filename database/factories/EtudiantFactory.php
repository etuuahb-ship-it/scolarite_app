<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Classe;
use App\Models\Etudiant;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Etudiant> */
class EtudiantFactory extends Factory
{
    protected $model = Etudiant::class;

    public function definition(): array
    {
        $sexe = fake()->randomElement(['F', 'M']);

        return [
            'prenom' => fake()->firstName($sexe === 'F' ? 'female' : 'male'),
            'nom' => fake()->lastName(),
            'sexe' => $sexe,
            'date_naissance' => fake()->dateTimeBetween('-26 years', '-18 years')->format('Y-m-d'),
            'email' => fake()->unique()->safeEmail(),
            'telephone' => fake()->numerify('77 ### ## ##'),
            'classe_id' => Classe::factory(),
        ];
    }
}
