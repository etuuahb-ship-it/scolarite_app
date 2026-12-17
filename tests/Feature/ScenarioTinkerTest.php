<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Classe;
use App\Models\Etudiant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** php artisan test --filter=ScenarioTinkerTest */
class ScenarioTinkerTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function connecte(string $role = 'admin'): static
    {
        return $this->actingAs(User::where('role', $role)->firstOrFail());
    }

    public function test_les_cinq_etapes_du_tp(): void
    {
        $this->assertSame(6, Classe::count());
        $this->assertSame(33, Etudiant::count());

        $classe = Classe::create([
            'code' => 'L1-IAD', 'libelle' => 'Licence 1 Intelligence artificielle',
            'niveau' => 'L1', 'filiere' => 'Intelligence artificielle', 'effectif_max' => 30,
        ]);
        $this->assertDatabaseHas('classes', ['code' => 'L1-IAD', 'effectif_max' => 30]);

        $awa = $classe->etudiants()->create([
            'prenom' => 'Awa', 'nom' => 'Ndiaye', 'sexe' => 'F',
            'date_naissance' => '2006-03-14', 'email' => 'awa.ndiaye@isi.sn',
        ]);
        $this->assertSame($classe->id, $awa->classe_id);
        $this->assertSame('ETU-'.now()->format('Y').'-0034', $awa->matricule);

        $l1 = Classe::niveau('L1')->withCount('etudiants')->orderBy('code')->get()
            ->pluck('etudiants_count', 'code')->all();
        $this->assertSame(['L1-GL' => 8, 'L1-IAD' => 1, 'L1-RSI' => 7], $l1);

        $classe->update(['effectif_max' => 35]);
        $this->assertSame(35, $classe->fresh()->effectif_max);
        $this->assertSame('Awa Ndiaye', $classe->etudiants()->latest('id')->first()->nom_complet);
    }

    public function test_une_classe_complete_refuse_une_inscription_par_formulaire(): void
    {
        $classe = Classe::where('code', 'M2-SIR')->firstOrFail();
        $classe->update(['effectif_max' => 3]); // 3 inscrits => complète

        $this->connecte()->post(route('etudiants.store'), [
            'prenom' => 'Test', 'nom' => 'Complet', 'sexe' => 'M',
            'email' => 'test.complet@isi.sn', 'classe_id' => $classe->id,
        ])->assertSessionHasErrors('classe_id');
    }

    public function test_inscription_par_formulaire(): void
    {
        $classe = Classe::where('code', 'L1-GL')->firstOrFail();

        $this->connecte('scolarite')->post(route('etudiants.store'), [
            'prenom' => 'awa', 'nom' => 'NDIAYE', 'sexe' => 'F',
            'email' => 'Awa.Ndiaye@ISI.sn', 'classe_id' => $classe->id,
        ])->assertSessionDoesntHaveErrors()->assertRedirect();

        $this->assertDatabaseHas('etudiants', [
            'prenom' => 'Awa', 'nom' => 'Ndiaye', 'email' => 'awa.ndiaye@isi.sn', 'classe_id' => $classe->id,
        ]);
    }

    public function test_les_pages_principales_repondent(): void
    {
        $classe = Classe::firstOrFail();
        $etudiant = Etudiant::firstOrFail();
        $this->connecte();

        $this->get(route('classes.index'))->assertOk()->assertSee('L1-GL');
        $this->get(route('classes.create'))->assertOk();
        $this->get(route('classes.show', $classe))->assertOk();
        $this->get(route('classes.edit', $classe))->assertOk();
        $this->get(route('etudiants.index'))->assertOk();
        $this->get(route('etudiants.index', ['q' => 'diop', 'classe_id' => $classe->id]))->assertOk();
        $this->get(route('etudiants.create'))->assertOk();
        $this->get(route('etudiants.show', $etudiant))->assertOk();
        $this->get(route('etudiants.edit', $etudiant))->assertOk();
    }

    public function test_creation_d_une_classe_par_formulaire(): void
    {
        $this->connecte()->post(route('classes.store'), [
            'code' => 'l1-iad', 'libelle' => 'Licence 1 Intelligence artificielle',
            'niveau' => 'L1', 'filiere' => 'Intelligence artificielle', 'effectif_max' => 30,
        ])->assertRedirect();

        $this->assertDatabaseHas('classes', ['code' => 'L1-IAD']);
    }

    public function test_le_code_doit_correspondre_au_niveau(): void
    {
        $this->connecte()->post(route('classes.store'), [
            'code' => 'L2-XYZ', 'libelle' => 'Test', 'niveau' => 'L1', 'filiere' => 'Test', 'effectif_max' => 30,
        ])->assertSessionHasErrors('code');
    }

    public function test_l_effectif_ne_peut_pas_passer_sous_le_nombre_d_inscrits(): void
    {
        $classe = Classe::where('code', 'L1-GL')->firstOrFail(); // 8 inscrits

        $this->connecte()->put(route('classes.update', $classe), [
            'code' => 'L1-GL', 'libelle' => $classe->libelle, 'niveau' => 'L1',
            'filiere' => $classe->filiere, 'effectif_max' => 5,
        ])->assertSessionHasErrors('effectif_max');
    }

    public function test_supprimer_une_classe_laisse_les_etudiants_sans_classe(): void
    {
        $classe = Classe::where('code', 'M1-IA')->firstOrFail();
        $this->connecte()->delete(route('classes.destroy', $classe))->assertRedirect(route('classes.index'));

        $this->assertDatabaseMissing('classes', ['code' => 'M1-IA']);
        $this->assertSame(4, Etudiant::whereNull('classe_id')->count());
    }

    public function test_un_enseignant_consulte_mais_ne_modifie_pas(): void
    {
        $this->connecte('enseignant');

        $this->get(route('classes.index'))->assertOk();
        $this->get(route('etudiants.index'))->assertOk();
        $this->get(route('classes.create'))->assertForbidden();
        $this->post(route('etudiants.store'), [])->assertForbidden();
        $this->delete(route('etudiants.destroy', Etudiant::firstOrFail()))->assertForbidden();
    }

    public function test_un_visiteur_non_connecte_est_renvoye_vers_la_connexion(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get(route('classes.index'))->assertRedirect('/login');
        $this->get(route('etudiants.index'))->assertRedirect('/login');
    }
}
