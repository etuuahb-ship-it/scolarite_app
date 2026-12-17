<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Classe;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ClasseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // l'accès est déjà filtré par le middleware de rôle
    }

    /** Code normalisé : majuscules, sans espaces. */
    protected function prepareForValidation(): void
    {
        if ($this->filled('code')) {
            $this->merge(['code' => strtoupper(str_replace(' ', '', (string) $this->input('code')))]);
        }
    }

    public function rules(): array
    {
        /** @var Classe|null $classe */
        $classe = $this->route('classe');

        return [
            'code' => ['required', 'string', 'max:20', 'regex:/^(L[1-3]|M[1-2])-[A-Z0-9]{2,10}$/',
                Rule::unique('classes', 'code')->ignore($classe?->id)],
            'libelle' => ['required', 'string', 'max:150'],
            'niveau' => ['required', Rule::in(Classe::NIVEAUX)],
            'filiere' => ['required', 'string', 'max:100'],
            'effectif_max' => ['required', 'integer', 'min:1', 'max:200'],
        ];
    }

    /** Le code doit commencer par le niveau choisi (L1-… pour le niveau L1). */
    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            $code = (string) $this->input('code');
            $niveau = (string) $this->input('niveau');
            if ($code !== '' && $niveau !== '' && ! $v->errors()->has('code') && ! str_starts_with($code, $niveau.'-')) {
                $v->errors()->add('code', "Le code doit commencer par « {$niveau}- » (niveau choisi).");
            }
        });
    }

    public function messages(): array
    {
        return [
            'code.regex' => 'Format attendu : niveau, tiret, lettres ou chiffres (ex. L1-IAD, M2-SIR).',
            'code.unique' => 'Ce code de classe existe déjà.',
        ];
    }

    public function attributes(): array
    {
        return ['libelle' => 'libellé', 'filiere' => 'filière', 'effectif_max' => 'effectif maximal'];
    }
}
