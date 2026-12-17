<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Classe;
use App\Models\Etudiant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EtudiantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // l'accès est déjà filtré par le middleware de rôle
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => mb_strtolower(trim((string) $this->input('email'))),
            'classe_id' => $this->filled('classe_id') ? $this->input('classe_id') : null,
            'date_naissance' => $this->filled('date_naissance') ? $this->input('date_naissance') : null,
            'telephone' => $this->filled('telephone') ? trim((string) $this->input('telephone')) : null,
        ]);
    }

    public function rules(): array
    {
        /** @var Etudiant|null $etudiant */
        $etudiant = $this->route('etudiant');

        return [
            'prenom' => ['required', 'string', 'max:80'],
            'nom' => ['required', 'string', 'max:80'],
            'sexe' => ['required', Rule::in(['F', 'M'])],
            'date_naissance' => ['nullable', 'date', 'before:today', 'after:1940-01-01'],
            'email' => ['required', 'email', 'max:150', Rule::unique('etudiants', 'email')->ignore($etudiant?->id)],
            'telephone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9 +().-]{8,20}$/'],
            'classe_id' => ['bail', 'nullable', 'integer', 'exists:classes,id', function ($attribute, $value, $fail) use ($etudiant) {
                $classe = Classe::withCount('etudiants')->find($value);
                // Une classe complète refuse toute nouvelle inscription (sauf si l'étudiant y est déjà).
                if ($classe && $classe->estComplete() && $etudiant?->classe_id !== $classe->id) {
                    $fail("La classe {$classe->code} est complète ({$classe->effectif_max} places).");
                }
            }],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Cette adresse e-mail est déjà utilisée par un autre étudiant.',
            'telephone.regex' => 'Numéro invalide (chiffres, espaces, +, - et parenthèses ; 8 à 20 caractères).',
            'classe_id.exists' => 'La classe choisie n’existe pas.',
        ];
    }

    public function attributes(): array
    {
        return [
            'prenom' => 'prénom', 'date_naissance' => 'date de naissance',
            'telephone' => 'téléphone', 'classe_id' => 'classe', 'email' => 'e-mail',
        ];
    }
}
