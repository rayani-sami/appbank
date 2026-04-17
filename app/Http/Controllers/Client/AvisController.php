<?php
namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Avis;
use App\Models\Offre;
use Illuminate\Http\Request;

class AvisController extends Controller
{
    public function index() {
        $avis = auth()->user()->avis()->with('offre')->latest()->paginate(10);
        $offres = Offre::where('est_active', true)->get();
        return view('client.avis.index', compact('avis','offres'));
    }

    public function store(Request $request) {
        $request->validate([
            'offre_id'    => 'nullable|exists:offres,id',
            'note'        => 'required|integer|min:1|max:5',
            'commentaire' => 'required|string|min:10|max:1000',
        ]);
        Avis::create([
            'client_id'   => auth()->id(),
            'offre_id'    => $request->offre_id,
            'note'        => $request->note,
            'commentaire' => $request->commentaire,
        ]);
        return back()->with('success', 'Votre avis a été publié. Merci !');
    }

    public function edit(Avis $avi) {
        abort_if($avi->client_id !== auth()->id(), 403);
        $offres = Offre::where('est_active', true)->get();
        return view('client.avis.edit', compact('avi','offres'));
    }

    public function update(Request $request, Avis $avi) {
        abort_if($avi->client_id !== auth()->id(), 403);
        $request->validate([
            'note'        => 'required|integer|min:1|max:5',
            'commentaire' => 'required|string|min:10|max:1000',
        ]);
        $avi->update($request->only('note','commentaire'));
        return redirect()->route('client.avis.index')->with('success', 'Avis modifié.');
    }
}
