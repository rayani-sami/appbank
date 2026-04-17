<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = ['client_id','agent_id','agence_id','date_rdv','heure_rdv','motif','description','statut','note_agent'];
    protected $casts = ['date_rdv'=>'date'];

    public function client() { return $this->belongsTo(User::class, 'client_id'); }
    public function agent() { return $this->belongsTo(User::class, 'agent_id'); }
    public function agence() { return $this->belongsTo(Agence::class); }

    public function statutLabel(): string {
        return match($this->statut) {
            'en_attente' => 'En attente',
            'accepte'    => 'Acceptée',
            'refuse'     => 'Refusée',
            'annule'     => 'Annulée',
            default      => $this->statut,
        };
    }

    public function statutClass(): string {
        return match($this->statut) {
            'accepte'    => 'success',
            'refuse'     => 'danger',
            'annule'     => 'secondary',
            default      => 'warning',
        };
    }
}
