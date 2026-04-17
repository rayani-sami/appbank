<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Offre extends Model
{
    protected $fillable = ['agent_id','categorie_id','titre','description','image','taux_interet','duree_mois','montant_min','montant_max','est_active','date_debut','date_fin'];
    protected $casts = ['date_debut'=>'date','date_fin'=>'date','est_active'=>'boolean'];

    public function agent() { return $this->belongsTo(User::class, 'agent_id'); }
    public function categorie() { return $this->belongsTo(CategorieOffre::class, 'categorie_id'); }
    public function avis() { return $this->hasMany(Avis::class); }
}
