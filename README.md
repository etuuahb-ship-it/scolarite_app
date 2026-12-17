# EduSecure — Gestion de la scolarité

Application Laravel 10 : gestion des notes (modules, saisie, validation, import/export) **et** gestion des
**classes** et des **étudiants** (TP Eloquent / Tinker), avec authentification et rôles.

## Installation (5 commandes)

Prérequis : PHP 8.1+ (extensions `sqlite3`, `mbstring`, `fileinfo`), Composer.

```bash
composer install
php artisan migrate:fresh --seed
php artisan serve
```

Ouvrir http://localhost:8000. Le fichier `.env` est déjà configuré (SQLite, locale `fr`, fuseau Africa/Dakar).
Si `APP_KEY` est vide : `php artisan key:generate`. Pour MySQL, voir les lignes commentées de `.env`.

## Comptes de démonstration

| Rôle | E-mail | Mot de passe | Droits |
|---|---|---|---|
| Administrateur | admin@uahb.sn | Admin@2026 | tout, y compris les utilisateurs |
| Scolarité | scolarite@uahb.sn | Demo@2026 | créer / modifier / supprimer classes, étudiants, modules, notes |
| Enseignant | prof@uahb.sn | Demo@2026 | consultation uniquement |

## Écrans

| URL | Contenu |
|---|---|
| `/classes` | liste, filtre par niveau, taux de remplissage |
| `/classes/{id}` | fiche + étudiants inscrits, inscription directe |
| `/etudiants` | liste paginée, recherche (nom, matricule, e-mail), filtre par classe |
| `/etudiants/{id}` | fiche étudiant |
| `/`, `/modules`, `/validation`, `/importation`, `/exportation`, `/profil`, `/utilisateurs` | écrans de gestion des notes |

Règles métier : matricule automatique `ETU-AAAA-NNNN` ; code de classe au format `L1-IAD` (doit commencer par le niveau) ;
une classe complète refuse toute inscription ; l'effectif maximal ne peut pas descendre sous le nombre d'inscrits ;
supprimer une classe laisse ses étudiants sans classe.

## Partie Tinker du TP

```bash
php artisan migrate:fresh --seed
php artisan tinker tinker/scenario.php     # rejoue les 5 étapes
php artisan scolarite:stats L1             # tableau des classes L1
```

## Tests

```bash
php artisan test
```

Les tests utilisent SQLite en mémoire (réglé dans `phpunit.xml`) et rejouent le scénario Tinker, les formulaires,
les droits par rôle et la redirection des visiteurs non connectés.

## Qualité du code (optionnel)

```bash
composer require --dev nunomaduro/larastan friendsofphp/php-cs-fixer
vendor/bin/php-cs-fixer fix --dry-run --diff     # style PSR-12 (config : .php-cs-fixer.dist.php)
vendor/bin/phpstan analyse --no-progress         # analyse statique (config : phpstan.neon)
```

## Structure ajoutée

```
app/Models/{Classe,Etudiant}.php          app/Http/Requests/{Classe,Etudiant}Request.php
app/Http/Controllers/{Classe,Etudiant}Controller.php
database/migrations/2026_12_17_*          database/seeders/{Classe,Etudiant}Seeder.php
database/factories/                       resources/views/{layouts,classes,etudiants,partials}/
lang/fr/                                  tinker/scenario.php      tests/
```
