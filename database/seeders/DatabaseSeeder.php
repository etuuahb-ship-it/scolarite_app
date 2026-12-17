<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['admin@uahb.sn', 'Admin|UAHB', 'Admin@2026', 'admin'],
            ['scolarite@uahb.sn', 'Service|Scolarité', 'Demo@2026', 'scolarite'],
            ['prof@uahb.sn', 'Prof|Démo', 'Demo@2026', 'enseignant'],
        ] as [$email, $name, $password, $role]) {
            User::firstOrCreate(compact('email'), compact('name', 'password'))->forceFill(compact('role'))->save();
        }

        foreach ([
            ['INF-101', 'Algorithmique I', 'Génie Informatique', 'Pr. Benali', 1, 'Actif'],
            ['INF-204', 'Bases de Données', 'Génie Logiciel', 'Pr. Mansouri', 3, 'Actif'],
            ['MGT-301', 'Management de Projet', 'Management', null, 5, 'En attente'],
            ['ANGL-101', 'Anglais Technique', 'Tronc Commun', 'Mme. Dubois', 1, 'Archivé'],
        ] as [$code, $title, $program, $manager, $semester, $status]) {
            Module::firstOrCreate(compact('code'), compact('title', 'program', 'manager', 'semester', 'status'));
        }

        foreach ([
            ['2023-0492', 'Alice Lemoine', 'A', 14.5, 12, 'pending'],
            ['2023-0105', 'Bastien Girard', 'A', 8, 10.5, 'pending'],
            ['2023-0881', 'Chloé Rousseau', 'B', 16, 15.5, 'validated'],
            ['2023-0112', 'David Martin', 'B', null, 11, 'rejected'],
            ['2023-0334', 'Émilie Lefebvre', 'A', 13, 14, 'pending'],
        ] as [$matricule, $name, $group, $exam, $cc, $status]) {
            Student::firstOrCreate(compact('matricule'), compact('name', 'group', 'exam', 'cc', 'status'));
        }

        // Classes puis étudiants (l'ordre compte : clé étrangère)
        $this->call([ClasseSeeder::class, EtudiantSeeder::class]);
    }
}
