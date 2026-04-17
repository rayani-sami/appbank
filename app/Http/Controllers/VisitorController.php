<?php
namespace App\Http\Controllers;

use App\Models\Agence;
use App\Models\Offre;
use App\Models\Avis;
use App\Models\MessageChatbot;
use Illuminate\Http\Request;

class VisitorController extends Controller
{
    public function home() {
        $offres = Offre::with('categorie')->where('est_active', true)->latest()->take(6)->get();
        $avis   = Avis::with('client')->where('est_visible', true)->latest()->take(6)->get();
        $agences = Agence::where('est_active', true)->get();
        return view('visitor.home', compact('offres','avis','agences'));
    }

    public function offres(Request $request) {
        $query = Offre::with(['categorie','agent'])->where('est_active', true);
        if ($request->categorie_id) $query->where('categorie_id', $request->categorie_id);
        $offres = $query->latest()->paginate(12);
        $categories = \App\Models\CategorieOffre::all();
        return view('visitor.offres', compact('offres','categories'));
    }

    public function agences() {
        $agences = Agence::where('est_active', true)->get();
        // Pass JSON for Leaflet
        $agencesJson = $agences->map(fn($a) => [
            'id'        => $a->id,
            'nom'       => $a->nom,
            'adresse'   => $a->adresse,
            'ville'     => $a->ville,
            'telephone' => $a->telephone,
            'lat'       => $a->latitude,
            'lng'       => $a->longitude,
            'ouverture' => $a->heure_ouverture,
            'fermeture' => $a->heure_fermeture,
        ]);
        return view('visitor.agences', compact('agences','agencesJson'));
    }

    public function chatbot() {
        return view('visitor.chatbot');
    }

    public function chatbotRepondre(Request $request) {
        $request->validate(['message' => 'required|string|max:500']);
        $message = strtolower(trim($request->message));
        $reponse = $this->genererReponse($message);

        MessageChatbot::create([
            'session_id'   => session()->getId(),
            'message_user' => $request->message,
            'reponse_bot'  => $reponse,
            'ip_address'   => $request->ip(),
        ]);

        return response()->json(['reponse' => $reponse]);
    }

    private function genererReponse(string $message): string {
        // Simple rule-based chatbot BH Tunisie
        if (str_contains($message, 'bonjour') || str_contains($message, 'salut') || str_contains($message, 'bonsoir')) {
            return "Bonjour ! Bienvenue chez BH Bank. Je suis votre assistant virtuel. Comment puis-je vous aider aujourd'hui ?";
        }
        if (str_contains($message, 'crédit') || str_contains($message, 'credit') || str_contains($message, 'prêt')) {
            return "BH Bank propose plusieurs types de crédits : Crédit Immobilier (jusqu'à 25 ans), Crédit Auto (jusqu'à 84 mois), et Crédit à la Consommation. Souhaitez-vous prendre un rendez-vous avec un conseiller ? Inscrivez-vous sur notre plateforme !";
        }
        if (str_contains($message, 'épargne') || str_contains($message, 'epargne') || str_contains($message, 'placement')) {
            return "Notre offre BH Plus vous permet de faire fructifier votre épargne avec un taux attractif de 4,25%. Aucun frais de gestion, et vos fonds restent disponibles à tout moment.";
        }
        if (str_contains($message, 'agence') || str_contains($message, 'adresse') || str_contains($message, 'localisation')) {
            return "BH Bank dispose de plusieurs agences en Tunisie (Tunis, Sfax, Sousse, Nabeul, Bizerte...). Consultez notre page 'Nos Agences' pour voir toutes les agences sur la carte interactive !";
        }
        if (str_contains($message, 'rendez-vous') || str_contains($message, 'rdv') || str_contains($message, 'réservation')) {
            return "Pour prendre un rendez-vous, inscrivez-vous ou connectez-vous à votre espace client. Vous pourrez choisir votre agence, la date et l'heure qui vous conviennent.";
        }
        if (str_contains($message, 'compte') || str_contains($message, 'ouverture')) {
            return "Pour ouvrir un compte chez BH Bank, vous pouvez vous inscrire en ligne ou visiter l'une de nos agences avec votre CIN. Notre équipe vous guidera dans toutes les démarches.";
        }
        if (str_contains($message, 'horaire') || str_contains($message, 'heure') || str_contains($message, 'ouvert')) {
            return "Nos agences sont généralement ouvertes du lundi au vendredi de 08h00 à 16h30. Les horaires peuvent varier selon les agences. Consultez notre carte pour les détails de chaque agence.";
        }
        if (str_contains($message, 'contact') || str_contains($message, 'téléphone') || str_contains($message, 'telephone')) {
            return "Vous pouvez nous contacter au : +216 71 126 000 (Siège Central). Ou visitez l'une de nos agences. Nous sommes à votre service !";
        }
        if (str_contains($message, 'merci') || str_contains($message, 'au revoir')) {
            return "Merci de votre confiance ! N'hésitez pas à revenir si vous avez d'autres questions. BH Bank est toujours à votre service. 🏦";
        }
        if (str_contains($message, 'offre') || str_contains($message, 'produit')) {
            return "Découvrez toutes nos offres bancaires dans la section 'Offres & Catalogues' : crédits immobiliers, épargne, solutions professionnelles et bien plus encore !";
        }
        return "Je suis désolé, je n'ai pas compris votre question. Vous pouvez me demander des informations sur nos crédits, l'épargne, nos agences, les horaires ou les rendez-vous. Comment puis-je vous aider ?";
    }
}
