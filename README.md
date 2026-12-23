# Colaimo

Application de gestion de la collecte de lait : suivi des **fournisseurs**, enregistrement des **collectes**, tableau de bord et **contrôle qualité** basé sur des seuils configurables (température, acidité, bactéries, matière grasse, protéines, lactose…).

## Stack technique

| Couche | Technologies |
| --- | --- |
| Backend | PHP ≥ 8.2, Laravel 12, Laravel Sanctum (tokens API) |
| Frontend | Vue 3, Inertia.js 2, Tailwind CSS 3, Vite 5 |
| Base de données | MySQL (production) ou SQLite (défaut, tests) |
| Tests | PHPUnit 11 (`php artisan test`, SQLite en mémoire) |

## Prérequis

- **PHP ≥ 8.2** (avec les extensions `pdo_mysql`/`pdo_sqlite`, `mbstring`, `xml`, `curl`…)
- **Composer 2**
- **Node.js ≥ 20.19** (22 recommandé : le fichier `.nvmrc` est fourni ; un Node trop ancien fait échouer le build Vite)
- MySQL ≥ 8 (uniquement si vous choisissez MySQL plutôt que SQLite)

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build        # ou « npm run dev » pendant le développement
```

### Base de données MySQL (optionnel)

Par défaut, `.env.example` utilise SQLite. Pour passer à MySQL :

```bash
php scripts/create_database.php   # crée la base « colaimo » (paramètres lus depuis .env)
```

Puis décommentez le bloc MySQL dans `.env` (`DB_CONNECTION=mysql`, `DB_DATABASE=colaimo`, …) et lancez `php artisan migrate`.

### Données de démonstration

```bash
php artisan db:seed
```

Crée notamment les seuils de qualité prédéfinis et deux comptes — mot de passe `password` pour les deux :

- `admin@colaimo.test` (rôle **admin** : accès aux fournisseurs et aux collectes)
- `employee@colaimo.test` (rôle **employee**)

## Commandes utiles

| Commande | Description |
| --- | --- |
| `composer setup` | Installation complète (dépendances, `.env`, clé, migrations, build) |
| `composer dev` | Serveur web + queue + logs + Vite, en parallèle |
| `npm run dev` / `npm run build` | Frontend Vite en développement / build de production |
| `php artisan test` | Suite de tests (authentification, profil) |

## Organisation du dépôt

```
app/
├── Http/Controllers/
│   ├── Api/       # Réponses JSON : Auth, Dashboard, Fournisseur, Collecte, Quality
│   ├── Web/       # Pages Inertia : Dashboard, Fournisseurs, Collectes, Quality
│   ├── Auth/      # Authentification web (session, générée par Breeze)
│   └── ProfileController.php
├── Helpers/       # ThresholdHelper (seuils de qualité)
├── Models/        # User, Fournisseur, Collecte, QualityThreshold
└── Services/      # QualityAnalysisService
resources/
├── js/Pages/      # Pages Vue/Inertia (Dashboard, Fournisseurs, Collectes, Quality, Auth, Profile)
└── views/         # app.blade.php (point d'entrée Inertia) et auth/login.blade.php (page de connexion)
routes/            # web.php (Inertia + API qualité par session), api.php (Sanctum), auth.php
database/          # migrations, seeders, factories
docs/              # THRESHOLD_FUNCTIONS.md — documentation des fonctions de seuils
scripts/           # Scripts ponctuels (create_database.php) — jamais à la racine du dépôt
```

### Conventions

- **Nouveau contrôleur renvoyant du JSON** → `app/Http/Controllers/Api/`
- **Nouvelle page web** → contrôleur dans `app/Http/Controllers/Web/` + page Vue dans `resources/js/Pages/`
- **Script utilitaire ponctuel** → `scripts/`
- **Documentation** → `docs/` (ou section dédiée ci-dessous)
- **Logs et fichiers temporaires** → jamais à la racine ; ils sont ignorés par Git (voir `.gitignore`)
- Les routes fournisseurs/collectes web sont réservées aux **admins** (middleware `admin`) ; l'API REST Sanctum est dans `routes/api.php`, les endpoints qualité par session dans `routes/web.php` (préfixe `/api/quality`)

## Documentation

- [Fonctions de seuils de qualité](docs/THRESHOLD_FUNCTIONS.md) — création/préréglages/validation des seuils (`ThresholdHelper`, modèle `QualityThreshold`)
- [Journal des modifications](CHANGELOG.md)

## Intégration continue

Le workflow `.github/workflows/tests.yml` lance la suite PHPUnit sur la branche `main` (PHP 8.2 à 8.4).
