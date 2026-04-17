<?php
namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function edit() {
        return view('client.profil.edit', ['user' => auth()->user()]);
    }

    public function update(Request $request) {
        $user = auth()->user();
        $request->validate([
            'nom'       => 'required|string|max:100',
            'prenom'    => 'required|string|max:100',
            'telephone' => 'nullable|string|max:20',
            'adresse'   => 'nullable|string|max:255',
            'photo'     => 'nullable|image|max:2048',
        ]);
        $data = $request->only('nom','prenom','telephone','adresse');
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('photos','public');
        }
        if ($request->filled('password')) {
            $request->validate([
                'current_password' => 'required',
                'password'         => 'min:8|confirmed',
            ]);
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Mot de passe actuel incorrect.']);
            }
            $data['password'] = Hash::make($request->password);
        }
        $user->update($data);
        return back()->with('success', 'Profil mis à jour avec succès.');
    }
}
