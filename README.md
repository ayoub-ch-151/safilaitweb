# Safilait — Logistique & Gestion des Commandes

Application web interne pour **Safilait**, avec deux rôles : **Agent Commercial** et **Agent Logistique**.

## Stack

- **Backend:** Laravel
- **Frontend:** Laravel Blade + Tailwind CSS (Vite)
- **Base de données:** MySQL (ou SQLite en dev)
- **Authentification:** Session + rôles (agent_commercial / agent_logistique)
- **Firebase:** Préparé pour notifications push (apps mobiles client / chauffeur)

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Configurer la base de données dans `.env` (MySQL recommandé en production) :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=safilait
DB_USERNAME=root
DB_PASSWORD=
```

Puis :

```bash
php artisan migrate
php artisan db:seed
npm install && npm run build
```

## Comptes de test (après `db:seed`)

| Rôle        | Identifiant  | Mot de passe |
|------------|--------------|--------------|
| Commercial | `commercial` | `password`   |
| Logistique | `logistique` | `password`   |

- **Commercial** → `/commercial/dashboard` (clients, commandes)
- **Logistique** → `/logistique/dashboard` (livraisons, tournées, camions)

## Routes principales

- `/login` — Connexion (redirection selon le rôle)
- `/commercial/dashboard` — Tableau de bord commercial
- `/commercial/clients` — Gestion clients
- `/commercial/commandes` — Gestion commandes (création, validation, bon de commande, facture)
- `/logistique/dashboard` — Tableau de bord logistique
- `/logistique/livraisons` — Livraisons (planification, bon de livraison)
- `/logistique/tournees` — Fiches de tournée (assignation livraisons / camions)
- `/logistique/camions` — Gestion camions

## Firebase (notifications)

Pour activer les notifications push vers les applications mobiles (client / chauffeur) :

1. Créer un projet Firebase et récupérer la **Clé serveur** (Cloud Messaging).
2. Dans `.env` :

```env
FIREBASE_PROJECT_ID=your-project-id
FIREBASE_SERVER_KEY=your-server-key
FIREBASE_FCM_ENABLED=true
```

3. Utiliser le service `App\Services\FirebaseService` pour envoyer des notifications (device tokens à fournir par les apps mobiles).

## Structure

- `app/Http/Controllers/Auth/` — Connexion / déconnexion
- `app/Http/Controllers/Commercial/` — Dashboard, clients, commandes
- `app/Http/Controllers/Logistique/` — Dashboard, livraisons, tournées, camions
- `app/Http/Middleware/` — `EnsureRoleCommercial`, `EnsureRoleLogistique`
- `app/Models/` — User, Client, Commande, Produit, Livraison, FicheTournee, Camion
- `app/Services/FirebaseService.php` — Envoi de notifications FCM
- `config/firebase.php` — Configuration Firebase
- `resources/views/layouts/app.blade.php` — Layout avec sidebar et barre du haut
- `resources/views/commercial/` et `resources/views/logistique/` — Vues par rôle

## Lancer l’application

```bash
php artisan serve
# Puis ouvrir http://127.0.0.1:8000 et se connecter avec commercial / password ou logistique / password
```

Pour recompiler les assets en mode développement :

```bash
npm run dev
```
