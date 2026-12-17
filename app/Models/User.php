<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    public const ROLES = ['admin' => 'Administrateur', 'scolarite' => 'Scolarité', 'enseignant' => 'Enseignant'];

    use HasApiTokens, HasFactory, Notifiable;

    /** Admin et scolarité peuvent créer / modifier / supprimer ; l'enseignant consulte. */
    public function canManage(): bool
    {
        return in_array($this->role, ['admin', 'scolarite'], true);
    }

    public function roleLabel(): string
    {
        return self::ROLES[$this->role] ?? $this->role;
    }

    public function avatarUrl(): ?string
    {
        return $this->avatar ? '/avatar/'.$this->id.'?v='.$this->updated_at->timestamp : null;
    }

    /** @var array<int, string> */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'department',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}
