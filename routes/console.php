<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
| php artisan scolarite:stats [niveau]
| Tableau récapitulatif des classes et de leurs effectifs.
*/
Artisan::command('scolarite:stats {niveau? : L1, L2, L3, M1 ou M2}', function (?string $niveau = null) {
    $classes = \App\Models\Classe::query()
        ->when($niveau, fn ($q) => $q->niveau(strtoupper($niveau)))
        ->withCount('etudiants')
        ->orderBy('code')
        ->get();

    $this->table(
        ['Code', 'Libellé', 'Inscrits', 'Effectif max', 'Places restantes'],
        $classes->map(fn ($c) => [$c->code, $c->libelle, $c->etudiants_count, $c->effectif_max, $c->placesRestantes()])
    );
    $this->info("Classes : {$classes->count()} — Étudiants : ".\App\Models\Etudiant::count());
})->purpose('Afficher les classes et leur nombre d\'étudiants');
