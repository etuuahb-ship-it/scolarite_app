<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Classe;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Classe> */
class ClasseFactory extends Factory
{
    protected $model = Classe::class;

    public function definition(): array
    {
        $niveau = fake()->randomElement(Classe::NIVEAUX);
        $filiere = fake()->randomElement(['Génie logiciel', 'Réseaux et télécoms', 'Data science', 'Cybersécurité']);

        return [
            'code' => $niveau.'-'.strtoupper(fake()->unique()->lexify('???')),
            'libelle' => ($niveau[0] === 'L' ? 'Licence ' : 'Master ').$niveau[1].' '.$filiere,
            'niveau' => $niveau,
            'filiere' => $filiere,
            'effectif_max' => fake()->randomElement([25, 30, 35, 40]),
        ];
    }
}
