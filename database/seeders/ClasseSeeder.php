<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Classe;
use Illuminate\Database\Seeder;

class ClasseSeeder extends Seeder
{
    /** Six classes de référence (données fixes : résultats Tinker reproductibles). */
    public function run(): void
    {
        $classes = [
            ['L1-GL',   'Licence 1 Génie logiciel',                                     'L1', 'Génie logiciel',                                    40],
            ['L1-RSI',  'Licence 1 Réseaux et systèmes informatiques',                  'L1', 'Réseaux et systèmes informatiques',                 35],
            ['L2-GL',   'Licence 2 Génie logiciel',                                     'L2', 'Génie logiciel',                                    35],
            ['L3-IAGE', 'Licence 3 Informatique appliquée à la gestion des entreprises', 'L3', 'Informatique appliquée à la gestion des entreprises', 30],
            ['M1-IA',   'Master 1 Intelligence artificielle',                           'M1', 'Intelligence artificielle',                         25],
            ['M2-SIR',  "Master 2 Systèmes d'information et réseaux",                   'M2', "Systèmes d'information et réseaux",                 25],
        ];

        foreach ($classes as [$code, $libelle, $niveau, $filiere, $effectif]) {
            Classe::firstOrCreate(['code' => $code], [
                'libelle' => $libelle, 'niveau' => $niveau, 'filiere' => $filiere, 'effectif_max' => $effectif,
            ]);
        }
    }
}
