<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Avis;
use Illuminate\Http\Request;

class AvisController extends Controller
{
    public function index()
    {
        $avis = Avis::with(['client', 'offre'])->latest()->paginate(20);
        return view('admin.avis.index', compact('avis'));
    }

    public function toggle(Avis $avi)
    {
        $avi->update(['est_visible' => !$avi->est_visible]);
        return back()->with('success', 'Visibilité de l\'avis mise à jour.');
    }

    public function destroy(Avis $avi)
    {
        $avi->delete();
        return redirect()->route('admin.avis.index')->with('success', 'Avis supprimé.');
    }
}
