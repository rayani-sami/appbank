<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Avis extends Model
{
    protected $fillable = ['client_id','offre_id','note','commentaire','est_visible'];
    public function client() { return $this->belongsTo(User::class, 'client_id'); }
    public function offre() { return $this->belongsTo(Offre::class); }
}
