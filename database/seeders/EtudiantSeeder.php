<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Classe;
use App\Models\Etudiant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EtudiantSeeder extends Seeder
{
    /** [prénom, nom, sexe, date de naissance] — 33 étudiants au total. */
    private const REPARTITION = [
        'L1-GL' => [
            ['Fatou', 'Diop', 'F', '2006-01-12'], ['Moussa', 'Diop', 'M', '2005-11-03'],
            ['Aminata', 'Sow', 'F', '2006-04-21'], ['Ibrahima', 'Ndiaye', 'M', '2006-02-08'],
            ['Mariama', 'Ba', 'F', '2006-07-30'], ['Cheikh', 'Fall', 'M', '2005-09-17'],
            ['Khady', 'Fall', 'F', '2006-05-05'], ['Mamadou', 'Sy', 'M', '2006-03-26'],
        ],
        'L1-RSI' => [
            ['Ndeye', 'Gueye', 'F', '2006-06-14'], ['Ousmane', 'Ba', 'M', '2005-12-01'],
            ['Coumba', 'Sarr', 'F', '2006-08-19'], ['Abdoulaye', 'Diouf', 'M', '2006-01-27'],
            ['Astou', 'Faye', 'F', '2006-10-09'], ['Pape', 'Sarr', 'M', '2005-10-22'],
            ['Modou', 'Gaye', 'M', '2006-02-15'],
        ],
        'L2-GL' => [
            ['Bineta', 'Cissé', 'F', '2005-03-11'], ['Lamine', 'Faye', 'M', '2004-12-29'],
            ['Rokhaya', 'Mbaye', 'F', '2005-05-02'], ['Serigne', 'Mbengue', 'M', '2005-01-18'],
            ['Seynabou', 'Diallo', 'F', '2005-07-07'], ['Babacar', 'Niang', 'M', '2004-11-13'],
        ],
        'L3-IAGE' => [
            ['Adama', 'Kane', 'F', '2004-02-24'], ['Alioune', 'Tall', 'M', '2003-09-30'],
            ['Dieynaba', 'Ndour', 'F', '2004-06-16'], ['Malick', 'Sène', 'M', '2004-04-04'],
            ['Aïssatou', 'Thiam', 'F', '2004-08-28'],
        ],
        'M1-IA' => [
            ['Omar', 'Camara', 'M', '2002-05-19'], ['Ramatoulaye', 'Seck', 'F', '2002-11-06'],
            ['Saliou', 'Wade', 'M', '2002-01-23'], ['Sokhna', 'Diagne', 'F', '2002-09-12'],
        ],
        'M2-SIR' => [
            ['El Hadji', 'Kébé', 'M', '2001-03-15'], ['Marième', 'Lo', 'F', '2001-07-25'],
            ['Assane', 'Touré', 'M', '2000-12-10'],
        ],
    ];

    /** Inscription via la relation : $classe->etudiants()->create() renseigne classe_id. */
    public function run(): void
    {
        if (Etudiant::exists()) {
            return; // seeder rejouable sans doublons
        }

        $tel = 1;
        foreach (self::REPARTITION as $code => $etudiants) {
            $classe = Classe::where('code', $code)->firstOrFail();
            foreach ($etudiants as [$prenom, $nom, $sexe, $naissance]) {
                $classe->etudiants()->create([
                    'prenom' => $prenom,
                    'nom' => $nom,
                    'sexe' => $sexe,
                    'date_naissance' => $naissance,
                    'email' => Str::slug($prenom, '').'.'.Str::slug($nom, '').'@isi.sn',
                    'telephone' => '77 100 '.str_pad((string) $tel++, 2, '0', STR_PAD_LEFT).' 00',
                ]);
            }
        }
    }
}
