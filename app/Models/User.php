<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nom', 'prenom', 'email', 'telephone', 'cin',
        'adresse', 'password', 'role', 'statut', 'photo',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['email_verified_at' => 'datetime', 'password' => 'hashed'];

    public function getNomCompletAttribute(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isAgent(): bool { return $this->role === 'agent'; }
    public function isClient(): bool { return $this->role === 'client'; }
    public function estBloque(): bool { return $this->statut === 'bloque'; }

    public function reservationsClient() { return $this->hasMany(Reservation::class, 'client_id'); }
    public function reservationsAgent() { return $this->hasMany(Reservation::class, 'agent_id'); }
    public function offres() { return $this->hasMany(Offre::class, 'agent_id'); }
    public function avis() { return $this->hasMany(Avis::class, 'client_id'); }
}
