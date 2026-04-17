<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin() {
        return auth()->check() ? redirect()->route('dashboard') : view('auth.login');
    }

    public function login(Request $request) {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'L\'email est obligatoire.',
            'password.required' => 'Le mot de passe est obligatoire.',
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password], $request->remember)) {
            $user = auth()->user();
            if ($user->estBloque()) {
                Auth::logout();
                return back()->with('error', 'Votre compte est bloqué. Contactez l\'administrateur.');
            }
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }
        return back()->with('error', 'Email ou mot de passe incorrect.')->withInput($request->only('email'));
    }

    public function showRegister() {
        return view('auth.register');
    }

    public function register(Request $request) {
        $request->validate([
            'nom'      => 'required|string|max:100',
            'prenom'   => 'required|string|max:100',
            'email'    => 'required|email|unique:users',
            'cin'      => 'required|string|size:8|unique:users',
            'telephone'=> 'nullable|string|max:20',
            'adresse'  => 'nullable|string|max:255',
            'password' => 'required|min:8|confirmed',
        ], [
            'email.unique'  => 'Cet email est déjà utilisé.',
            'cin.unique'    => 'Ce CIN est déjà enregistré.',
            'cin.size'      => 'Le CIN doit contenir 8 chiffres.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'password.min'  => 'Le mot de passe doit contenir au moins 8 caractères.',
        ]);

        $user = User::create([
            'nom'       => $request->nom,
            'prenom'    => $request->prenom,
            'email'     => $request->email,
            'cin'       => $request->cin,
            'telephone' => $request->telephone,
            'adresse'   => $request->adresse,
            'password'  => Hash::make($request->password),
            'role'      => 'client',
            'statut'    => 'actif',
        ]);

        Auth::login($user);
        return redirect()->route('dashboard')->with('success', 'Bienvenue ' . $user->prenom . ' !');
    }

    public function dashboard() {
        $user = auth()->user();
        return match($user->role) {
            'admin'  => redirect()->route('admin.dashboard'),
            'agent'  => redirect()->route('agent.dashboard'),
            'client' => redirect()->route('client.dashboard'),
            default  => redirect()->route('login'),
        };
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Vous avez été déconnecté.');
    }
}
