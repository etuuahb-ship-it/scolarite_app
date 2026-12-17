<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ClasseRequest;
use App\Models\Classe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClasseController extends Controller
{
    /** Liste des classes avec le nombre d'étudiants (filtre facultatif par niveau). */
    public function index(Request $request): View
    {
        $niveau = $request->query('niveau');

        $classes = Classe::query()
            ->when(in_array($niveau, Classe::NIVEAUX, true), fn ($q) => $q->niveau($niveau))
            ->withCount('etudiants')
            ->orderBy('niveau')
            ->orderBy('code')
            ->get();

        return view('classes.index', ['classes' => $classes, 'niveau' => $niveau, 'niveaux' => Classe::NIVEAUX]);
    }

    public function create(): View
    {
        return view('classes.create', ['classe' => new Classe(['effectif_max' => 30]), 'niveaux' => Classe::NIVEAUX]);
    }

    public function store(ClasseRequest $request): RedirectResponse
    {
        $classe = Classe::create($request->validated());

        return redirect()->route('classes.show', $classe)->with('ok', "Classe {$classe->code} créée.");
    }

    public function show(Classe $classe): View
    {
        $classe->loadCount('etudiants')->load(['etudiants' => fn ($q) => $q->orderBy('nom')->orderBy('prenom')]);

        return view('classes.show', ['classe' => $classe]);
    }

    public function edit(Classe $classe): View
    {
        return view('classes.edit', ['classe' => $classe, 'niveaux' => Classe::NIVEAUX]);
    }

    public function update(ClasseRequest $request, Classe $classe): RedirectResponse
    {
        $inscrits = $classe->etudiants()->count();
        if ($request->integer('effectif_max') < $inscrits) {
            return back()->withInput()->withErrors([
                'effectif_max' => "L'effectif maximal ne peut pas être inférieur au nombre d'inscrits ({$inscrits}).",
            ]);
        }

        $classe->update($request->validated());

        return redirect()->route('classes.show', $classe)->with('ok', "Classe {$classe->code} mise à jour.");
    }

    public function destroy(Classe $classe): RedirectResponse
    {
        $nb = $classe->etudiants()->count();
        $classe->delete(); // les étudiants restent, sans classe (nullOnDelete)

        return redirect()->route('classes.index')->with('ok', "Classe {$classe->code} supprimée"
            .($nb ? " ({$nb} étudiant(s) désormais sans classe)." : '.'));
    }
}
