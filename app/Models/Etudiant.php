<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property string $matricule
 * @property string $prenom
 * @property string $nom
 * @property string $sexe
 * @property \Illuminate\Support\Carbon|null $date_naissance
 * @property string $email
 * @property string|null $telephone
 * @property int|null $classe_id
 * @property-read string $nom_complet
 */
class Etudiant extends Model
{
    use HasFactory;

    protected $fillable = [
        'matricule', 'prenom', 'nom', 'sexe', 'date_naissance', 'email', 'telephone', 'classe_id',
    ];

    protected $casts = ['date_naissance' => 'date'];

    /** Matricule attribué automatiquement (ETU-AAAA-NNNN) s'il n'est pas fourni. */
    protected static function booted(): void
    {
        static::creating(function (Etudiant $etudiant) {
            if (empty($etudiant->matricule)) {
                $etudiant->matricule = self::prochainMatricule();
            }
        });
    }

    public static function prochainMatricule(): string
    {
        $prefixe = 'ETU-'.now()->format('Y').'-';
        $dernier = static::where('matricule', 'like', $prefixe.'%')->max('matricule');
        $rang = $dernier ? ((int) substr($dernier, -4)) + 1 : 1;

        return $prefixe.str_pad((string) $rang, 4, '0', STR_PAD_LEFT);
    }

    /** Un étudiant appartient à une classe (N → 1). */
    public function classe(): BelongsTo
    {
        return $this->belongsTo(Classe::class);
    }

    /** $etudiant->nom_complet → « Awa Ndiaye » */
    protected function nomComplet(): Attribute
    {
        return Attribute::get(fn () => trim("{$this->prenom} {$this->nom}"));
    }

    protected function nom(): Attribute
    {
        return Attribute::set(fn (string $value) => mb_convert_case(trim($value), MB_CASE_TITLE));
    }

    protected function prenom(): Attribute
    {
        return Attribute::set(fn (string $value) => mb_convert_case(trim($value), MB_CASE_TITLE));
    }

    protected function email(): Attribute
    {
        return Attribute::set(fn (string $value) => mb_strtolower(trim($value)));
    }
}
