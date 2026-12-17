<?php
/*
|--------------------------------------------------------------------------
| Scénario Tinker du TP — à exécuter sur une base fraîchement remplie
|--------------------------------------------------------------------------
|   php artisan migrate:fresh --seed
|   php artisan tinker tinker/scenario.php
| La console reste ouverte ensuite : $classe et $awa sont disponibles.
*/

use App\Models\Classe;
use App\Models\Etudiant;

$titre = fn (string $t) => print(PHP_EOL."=== {$t} ===".PHP_EOL);

$titre('1. Comptage');
echo 'Classes   : '.Classe::count().PHP_EOL;
echo 'Étudiants : '.Etudiant::count().PHP_EOL;

$titre('2. Création de la classe L1-IAD');
$classe = Classe::create([
    'code' => 'L1-IAD',
    'libelle' => 'Licence 1 Intelligence artificielle',
    'niveau' => 'L1',
    'filiere' => 'Intelligence artificielle',
    'effectif_max' => 30,
]);
echo "Classe #{$classe->id} créée : {$classe->intitule} (effectif max {$classe->effectif_max})".PHP_EOL;

$titre("3. Inscription d'Awa Ndiaye");
$awa = $classe->etudiants()->create([
    'prenom' => 'Awa', 'nom' => 'Ndiaye', 'sexe' => 'F',
    'date_naissance' => '2006-03-14', 'email' => 'awa.ndiaye@isi.sn', 'telephone' => '77 123 45 67',
]);
echo "{$awa->nom_complet} — matricule {$awa->matricule} — classe_id {$awa->classe_id}".PHP_EOL;

$titre("4. Classes L1 et nombre d'étudiants");
Classe::niveau('L1')->withCount('etudiants')->orderBy('code')->get()
    ->each(fn (Classe $c) => printf("%-8s %-45s %2d étudiant(s) / %d%s",
        $c->code, $c->libelle, $c->etudiants_count, $c->effectif_max, PHP_EOL));

$titre("5. Mise à jour de l'effectif et dernière inscrite");
$classe->update(['effectif_max' => 35]);
echo 'Effectif maximal de L1-IAD : '.$classe->fresh()->effectif_max.PHP_EOL;
echo 'Dernière inscrite : '.$classe->etudiants()->latest('id')->first()->nom_complet.PHP_EOL;
