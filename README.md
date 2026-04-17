# BHConnect — Application Web BH Bank Tunisie

Application de gestion bancaire développée dans le cadre d'un stage à BH Bank Tunisie.

## Stack technique

- **Backend :** Laravel 11 + PHP 8.2
- **Base de données :** MySQL
- **Frontend :** Blade + Bootstrap 5
- **Carte interactive :** Leaflet.js (OpenStreetMap)
- **Icônes :** Font Awesome 6

---

## Rôles utilisateurs

| Rôle | Fonctionnalités |
|------|----------------|
| **Admin** | Gérer clients, gérer agents (CRUD + bloquer/débloquer), gérer agences avec carte Leaflet, tableau de bord |
| **Agent de Bank** | Traiter les réservations (accepter/refuser), gérer offres & catalogues bancaires |
| **Client** | Réserver un RDV (avec carte Leaflet), modifier/annuler, consulter avis, modifier profil |
| **Visiteur** | Consulter offres, carte des agences (Leaflet), chatbot, inscription |

---

## Installation

### 1. Cloner / Décompresser le projet
```bash
cd votre-dossier
```

### 2. Installer les dépendances PHP
```bash
composer install
```

### 3. Configurer l'environnement
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configurer la base de données
Dans `.env`, modifier :
```
DB_DATABASE=bhconnect
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe
```

### 5. Créer la base de données MySQL
```sql
CREATE DATABASE bhconnect CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Lancer les migrations et les seeders
```bash
php artisan migrate --seed
```

### 7. Créer le lien de stockage (pour les images)
```bash
php artisan storage:link
```

### 8. Lancer le serveur de développement
```bash
php artisan serve
```

### 9. Accéder à l'application
Ouvrir : http://localhost:8000

---

## Comptes de démonstration

| Rôle | Email | Mot de passe |
|------|-------|-------------|
| Admin | admin@bh.com.tn | password |
| Agent 1 | agent1@bh.com.tn | password |
| Agent 2 | agent2@bh.com.tn | password |
| Client 1 | client1@bh.com.tn | password |
| Client 2 | client2@bh.com.tn | password |

---

## Fonctionnalités Leaflet.js

- **Page Agences (Visiteur)** : Carte interactive avec tous les marqueurs BH Bank, panneau latéral cliquable, recherche par ville
- **Création de RDV (Client)** : Mini-carte affichée dynamiquement lors du choix d'une agence
- **Détail RDV (Client)** : Carte de localisation de l'agence choisie
- **Gestion Agences (Admin)** : Picker de coordonnées sur la carte pour placer une agence
- **Page d'accueil** : Carte aperçu des agences

---

## Structure du projet

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/         (Dashboard, ClientController, AgentController, AgenceController)
│   │   ├── Agent/         (DashboardController, ReservationController, OffreController)
│   │   ├── Client/        (DashboardController, ReservationController, AvisController, ProfilController)
│   │   ├── Auth/          (AuthController)
│   │   └── VisitorController
│   └── Middleware/
│       └── RoleMiddleware
├── Models/
│   (User, Agence, Offre, CategorieOffre, Reservation, Avis, MessageChatbot)
database/
├── migrations/
└── seeders/
resources/views/
├── layouts/     (app.blade.php, dashboard.blade.php)
├── auth/        (login, register)
├── admin/       (dashboard, clients, agents, agences)
├── agent/       (dashboard, reservations, offres)
├── client/      (dashboard, reservations, avis, profil)
└── visitor/     (home, offres, agences, chatbot)
routes/
└── web.php
public/
├── css/bh.css
└── js/bh.js
```

---

## Développé par

Stage BH Bank Tunisie — 2024/2025
