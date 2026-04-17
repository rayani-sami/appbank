<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Agence extends Model
{
    protected $fillable = ['nom','adresse','ville','telephone','email','latitude','longitude','heure_ouverture','heure_fermeture','est_active'];

    public function reservations() { return $this->hasMany(Reservation::class); }
}
