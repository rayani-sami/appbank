<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Agence;
use App\Models\Offre;
use App\Models\CategorieOffre;
use App\Models\Reservation;
use App\Models\Avis;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── ADMIN ──
        User::create([
            'nom' => 'Ben Ali',
            'prenom' => 'Admin',
            'email' => 'admin@bh.com.tn',
            'telephone' => '+216 71 000 001',
            'cin' => '00000001',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'statut' => 'actif',
        ]);

        // ── AGENTS ──
        $agent1 = User::create([
            'nom' => 'Trabelsi',
            'prenom' => 'Sami',
            'email' => 'agent1@bh.com.tn',
            'telephone' => '+216 71 000 002',
            'cin' => '00000002',
            'password' => Hash::make('password'),
            'role' => 'agent',
            'statut' => 'actif',
        ]);
        $agent2 = User::create([
            'nom' => 'Miled',
            'prenom' => 'Rania',
            'email' => 'agent2@bh.com.tn',
            'telephone' => '+216 71 000 003',
            'cin' => '00000003',
            'password' => Hash::make('password'),
            'role' => 'agent',
            'statut' => 'actif',
        ]);

        // ── CLIENTS ──
        $client1 = User::create([
            'nom' => 'Gharbi',
            'prenom' => 'Mohamed',
            'email' => 'client1@bh.com.tn',
            'telephone' => '+216 22 111 111',
            'cin' => '11111111',
            'adresse' => '12 Rue Habib Bourguiba, Tunis',
            'password' => Hash::make('password'),
            'role' => 'client',
            'statut' => 'actif',
        ]);
        $client2 = User::create([
            'nom' => 'Ferchichi',
            'prenom' => 'Fatma',
            'email' => 'client2@bh.com.tn',
            'telephone' => '+216 25 222 222',
            'cin' => '22222222',
            'adresse' => '5 Avenue de la République, Sfax',
            'password' => Hash::make('password'),
            'role' => 'client',
            'statut' => 'actif',
        ]);

        // ── AGENCES (avec coordonnées Leaflet réelles Tunisie) ──
        $agence1 = Agence::create([
            'nom' => 'BH Bank - Siège Central',
            'adresse' => '18 Avenue Mohamed V',
            'ville' => 'Tunis',
            'telephone' => '+216 71 126 000',
            'email' => 'siege@bh.com.tn',
            'latitude' => 36.8190,
            'longitude' => 10.1658,
            'heure_ouverture' => '08:00',
            'heure_fermeture' => '16:30',
        ]);
        $agence2 = Agence::create([
            'nom' => 'BH Bank - Sfax',
            'adresse' => '22 Avenue Habib Bourguiba',
            'ville' => 'Sfax',
            'telephone' => '+216 74 220 100',
            'email' => 'sfax@bh.com.tn',
            'latitude' => 34.7406,
            'longitude' => 10.7603,
            'heure_ouverture' => '08:00',
            'heure_fermeture' => '16:30',
        ]);
        $agence3 = Agence::create([
            'nom' => 'BH Bank - Sousse',
            'adresse' => '10 Avenue du 14 Janvier',
            'ville' => 'Sousse',
            'telephone' => '+216 73 210 200',
            'email' => 'sousse@bh.com.tn',
            'latitude' => 35.8256,
            'longitude' => 10.6369,
            'heure_ouverture' => '08:00',
            'heure_fermeture' => '16:30',
        ]);
        Agence::create([
            'nom' => 'BH Bank - Nabeul',
            'adresse' => '3 Rue de la Paix',
            'ville' => 'Nabeul',
            'telephone' => '+216 72 285 300',
            'email' => 'nabeul@bh.com.tn',
            'latitude' => 36.4514,
            'longitude' => 10.7357,
            'heure_ouverture' => '08:00',
            'heure_fermeture' => '16:00',
        ]);
        Agence::create([
            'nom' => 'BH Bank - Bizerte',
            'adresse' => '15 Avenue Habib Thameur',
            'ville' => 'Bizerte',
            'telephone' => '+216 72 432 400',
            'email' => 'bizerte@bh.com.tn',
            'latitude' => 37.2744,
            'longitude' => 9.8739,
            'heure_ouverture' => '08:00',
            'heure_fermeture' => '16:00',
        ]);

        // ── CATÉGORIES & OFFRES ──
        $catCredit = CategorieOffre::create(['nom' => 'Crédits Immobiliers', 'icone' => 'fa-home']);
        $catEpargne = CategorieOffre::create(['nom' => 'Épargne & Placement', 'icone' => 'fa-piggy-bank']);
        $catPro = CategorieOffre::create(['nom' => 'Solutions Professionnelles', 'icone' => 'fa-briefcase']);
        $catConsom = CategorieOffre::create(['nom' => 'Crédits à la Consommation', 'icone' => 'fa-credit-card']);

        $offre1 = Offre::create([
            'agent_id' => $agent1->id,
            'categorie_id' => $catCredit->id,
            'titre' => 'Crédit Immobilier BH Habitat',
            'description' => 'Financez votre logement avec notre offre BH Habitat. Taux préférentiel, durée flexible jusqu\'à 25 ans, remboursement adapté à vos revenus. Idéal pour l\'achat, la construction ou la rénovation.',
            'taux_interet' => 7.5,
            'duree_mois' => 300,
            'montant_min' => 10000.000,
            'montant_max' => 500000.000,
            'est_active' => true,
            'date_debut' => now(),
            'date_fin' => now()->addYear(),
        ]);
        $offre2 = Offre::create([
            'agent_id' => $agent1->id,
            'categorie_id' => $catEpargne->id,
            'titre' => 'Compte Épargne BH Plus',
            'description' => 'Faites fructifier votre épargne avec BH Plus. Taux d\'intérêt attractif, disponibilité de vos fonds, aucun frais de gestion. Idéal pour constituer une épargne de précaution.',
            'taux_interet' => 4.25,
            'duree_mois' => null,
            'montant_min' => 100.000,
            'montant_max' => null,
            'est_active' => true,
        ]);
        $offre3 = Offre::create([
            'agent_id' => $agent2->id,
            'categorie_id' => $catPro->id,
            'titre' => 'Pack Entreprise BH Business',
            'description' => 'Solutions complètes pour les PME et grandes entreprises. Compte courant professionnel, ligne de crédit, terminaux de paiement, virements internationaux et accompagnement dédié.',
            'taux_interet' => null,
            'est_active' => true,
        ]);
        Offre::create([
            'agent_id' => $agent2->id,
            'categorie_id' => $catConsom->id,
            'titre' => 'Crédit Auto BH Voiture',
            'description' => 'Achetez votre voiture neuve ou d\'occasion avec notre crédit auto. Financement jusqu\'à 100% du prix, durée jusqu\'à 84 mois, réponse rapide sous 48h.',
            'taux_interet' => 9.0,
            'duree_mois' => 84,
            'montant_min' => 5000.000,
            'montant_max' => 150000.000,
            'est_active' => true,
        ]);

        // ── RÉSERVATIONS ──
        Reservation::create([
            'client_id' => $client1->id,
            'agent_id' => $agent1->id,
            'agence_id' => $agence1->id,
            'date_rdv' => now()->addDays(3)->format('Y-m-d'),
            'heure_rdv' => '10:00:00',
            'motif' => 'Demande de crédit immobilier',
            'description' => 'Je souhaite me renseigner sur le crédit BH Habitat pour l\'achat d\'un appartement à Tunis.',
            'statut' => 'accepte',
            'note_agent' => 'Dossier complet à préparer. RDV confirmé.',
        ]);
        Reservation::create([
            'client_id' => $client2->id,
            'agence_id' => $agence2->id,
            'date_rdv' => now()->addDays(5)->format('Y-m-d'),
            'heure_rdv' => '14:30:00',
            'motif' => 'Ouverture de compte professionnel',
            'statut' => 'en_attente',
        ]);

        // ── AVIS ──
        Avis::create([
            'client_id' => $client1->id,
            'offre_id' => $offre1->id,
            'note' => 5,
            'commentaire' => 'Excellent service ! Le processus de demande de crédit était simple et rapide. Je recommande vivement BH Bank.',
        ]);
        Avis::create([
            'client_id' => $client2->id,
            'offre_id' => $offre2->id,
            'note' => 4,
            'commentaire' => 'Bonne offre d\'épargne avec un taux compétitif. Le personnel est très accueillant et professionnel.',
        ]);
    }
}
