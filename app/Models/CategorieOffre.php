<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CategorieOffre extends Model
{
    protected $fillable = ['nom','icone'];
    protected $table ='categories_offres';
    public function offres() { return $this->hasMany(Offre::class, 'categorie_id'); }
}
