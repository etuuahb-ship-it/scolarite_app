<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\EtudiantRequest;
use App\Models\Classe;
use App\Models\Etudiant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EtudiantController extends Controller
{
    /** Liste paginée : recherche (nom, prénom, matricule, e-mail) et filtre par classe. */
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $classeId = $request->query('classe_id');

        $etudiants = Etudiant::query()
            ->with('classe')
            ->when($q !== '', function ($query) use ($q) {
                $like = '%'.addcslashes($q, '%_\\').'%';
                $query->where(fn ($w) => $w->where('nom', 'like', $like)
                    ->orWhere('prenom', 'like', $like)
                    ->orWhere('matricule', 'like', $like)
                    ->orWhere('email', 'like', $like));
            })
            ->when($classeId === 'aucune', fn ($query) => $query->whereNull('classe_id'))
            ->when(ctype_digit((string) $classeId), fn ($query) => $query->where('classe_id', $classeId))
            ->orderBy('nom')->orderBy('prenom')
            ->paginate(15)
            ->withQueryString();

        return view('etudiants.index', [
            'etudiants' => $etudiants,
            'classes' => Classe::orderBy('code')->get(['id', 'code']),
            'q' => $q,
            'classeId' => $classeId,
        ]);
    }

    public function create(Request $request): View
    {
        return view('etudiants.create', [
            'etudiant' => new Etudiant(['classe_id' => $request->query('classe_id')]),
            'classes' => $this->classesAvecPlaces(),
        ]);
    }

    public function store(EtudiantRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Inscription à travers la relation (comme à l'étape 3 du scénario Tinker)
        $etudiant = $data['classe_id']
            ? Classe::findOrFail($data['classe_id'])->etudiants()->create($data)
            : Etudiant::create($data);

        return redirect()->route('etudiants.show', $etudiant)
            ->with('ok', "{$etudiant->nom_complet} inscrit(e) — matricule {$etudiant->matricule}.");
    }

    public function show(Etudiant $etudiant): View
    {
        return view('etudiants.show', ['etudiant' => $etudiant->load('classe')]);
    }

    public function edit(Etudiant $etudiant): View
    {
        return view('etudiants.edit', ['etudiant' => $etudiant, 'classes' => $this->classesAvecPlaces()]);
    }

    public function update(EtudiantRequest $request, Etudiant $etudiant): RedirectResponse
    {
        $etudiant->update($request->validated());

        return redirect()->route('etudiants.show', $etudiant)->with('ok', 'Fiche mise à jour.');
    }

    public function destroy(Etudiant $etudiant): RedirectResponse
    {
        $etudiant->delete();

        return redirect()->route('etudiants.index')->with('ok', "{$etudiant->nom_complet} supprimé(e).");
    }

    private function classesAvecPlaces()
    {
        return Classe::withCount('etudiants')->orderBy('code')->get();
    }
}
