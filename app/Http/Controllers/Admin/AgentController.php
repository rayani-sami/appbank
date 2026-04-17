<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AgentController extends Controller
{
    public function index(Request $request) {
        $query = User::where('role', 'agent');
        if ($request->search) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('nom','like',"%$s%")->orWhere('prenom','like',"%$s%")->orWhere('email','like',"%$s%"));
        }
        if ($request->statut) $query->where('statut', $request->statut);
        $agents = $query->latest()->paginate(15);
        return view('admin.agents.index', compact('agents'));
    }

    public function create() { return view('admin.agents.create'); }

    public function store(Request $request) {
        $request->validate([
            'nom'      => 'required|string|max:100',
            'prenom'   => 'required|string|max:100',
            'email'    => 'required|email|unique:users',
            'cin'      => 'required|string|size:8|unique:users',
            'telephone'=> 'nullable|string|max:20',
            'password' => 'required|min:8|confirmed',
        ]);
        User::create([
            'nom'       => $request->nom,
            'prenom'    => $request->prenom,
            'email'     => $request->email,
            'cin'       => $request->cin,
            'telephone' => $request->telephone,
            'password'  => Hash::make($request->password),
            'role'      => 'agent',
            'statut'    => 'actif',
        ]);
        return redirect()->route('admin.agents.index')->with('success', 'Agent créé avec succès.');
    }

    public function show(User $agent) {
        abort_if($agent->role !== 'agent', 404);
        $agent->load('offres','reservationsAgent.client');
        return view('admin.agents.show', compact('agent'));
    }

    public function edit(User $agent) {
        abort_if($agent->role !== 'agent', 404);
        return view('admin.agents.edit', compact('agent'));
    }

    public function update(Request $request, User $agent) {
        abort_if($agent->role !== 'agent', 404);
        $request->validate([
            'nom'      => 'required|string|max:100',
            'prenom'   => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email,'.$agent->id,
            'telephone'=> 'nullable|string|max:20',
        ]);
        $data = $request->only('nom','prenom','email','telephone');
        if ($request->filled('password')) {
            $request->validate(['password'=>'min:8|confirmed']);
            $data['password'] = Hash::make($request->password);
        }
        $agent->update($data);
        return redirect()->route('admin.agents.index')->with('success', 'Agent mis à jour.');
    }

    public function bloquer(User $agent) {
        abort_if($agent->role !== 'agent', 404);
        $agent->update(['statut' => 'bloque']);
        return back()->with('success', 'Agent bloqué.');
    }

    public function debloquer(User $agent) {
        abort_if($agent->role !== 'agent', 404);
        $agent->update(['statut' => 'actif']);
        return back()->with('success', 'Agent débloqué.');
    }

    public function destroy(User $agent) {
        abort_if($agent->role !== 'agent', 404);
        $agent->delete();
        return redirect()->route('admin.agents.index')->with('success', 'Agent supprimé.');
    }
}
