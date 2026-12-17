<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Une classe (ex. L1-IAD) regroupe plusieurs étudiants.
 * NB : « Class » est un mot réservé en PHP, d'où le nom « Classe ».
 *
 * @property int $id
 * @property string $code
 * @property string $libelle
 * @property string $niveau
 * @property string $filiere
 * @property int $effectif_max
 * @property-read int|null $etudiants_count
 * @property-read string $intitule
 */
class Classe extends Model
{
    use HasFactory;

    protected $table = 'classes';

    public const NIVEAUX = ['L1', 'L2', 'L3', 'M1', 'M2'];

    protected $fillable = ['code', 'libelle', 'niveau', 'filiere', 'effectif_max'];

    protected $casts = ['effectif_max' => 'integer'];

    /** Une classe possède plusieurs étudiants (1 → N). */
    public function etudiants(): HasMany
    {
        return $this->hasMany(Etudiant::class);
    }

    /** Classe::niveau('L1')->get() */
    public function scopeNiveau(Builder $query, string $niveau): Builder
    {
        return $query->where('niveau', $niveau);
    }

    /** « L1-IAD — Licence 1 Intelligence artificielle » */
    protected function intitule(): Attribute
    {
        return Attribute::get(fn () => "{$this->code} — {$this->libelle}");
    }

    /** Utilise etudiants_count si withCount('etudiants') a été appelé (évite une requête). */
    public function nombreInscrits(): int
    {
        return array_key_exists('etudiants_count', $this->getAttributes())
            ? (int) $this->etudiants_count
            : $this->etudiants()->count();
    }

    public function placesRestantes(): int
    {
        return max(0, $this->effectif_max - $this->nombreInscrits());
    }

    public function estComplete(): bool
    {
        return $this->placesRestantes() === 0;
    }
}
