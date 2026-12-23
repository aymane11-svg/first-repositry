# Journal des modifications

Toutes les modifications notables de ce projet sont documentées ici.
Format basé sur [Keep a Changelog](https://keepachangelog.com/fr/1.1.0/),
numérotation des versions selon [Semantic Versioning](https://semver.org/lang/fr/).

## [Non publié]

### Modifié

- Réorganisation du dépôt :
  - les contrôleurs JSON/API (`Auth`, `Dashboard`, `Fournisseur`, `Collecte`, `Quality`)
    sont déplacés de `app/Http/Controllers/` vers `app/Http/Controllers/Api/`
    (les contrôleurs de pages Inertia restent dans `Web/`) — routes inchangées ;
  - `create_db.php` (racine) → `scripts/create_database.php`, qui lit maintenant
    la configuration depuis l'environnement/`.env` au lieu de valeurs codées en dur ;
  - nom du paquet Composer : `laravel/laravel` → `colaimo/colaimo`, description du projet ;
  - `README.md` et ce journal remplacent ceux du squelette Laravel par la documentation du projet Colaimo ;
  - `.env.example` : `APP_NAME=Colaimo`, bloc MySQL commenté (SQLite reste le défaut).

### Corrigé

- Branchement des routes profil (`profile.edit/update/destroy`) dans `routes/auth.php` :
  le contrôleur, les pages Vue et les tests existaient, mais aucune route n'était déclarée
  (le layout appelait `route('profile.edit')` sans route correspondante) ;
- CI : le workflow de tests se déclenchait sur `master`/`*.x` au lieu de `main`.

### Supprimé

- Vues Blade mortes `resources/views/collectes/`, `resources/views/fournisseurs/` et
  `resources/views/layouts/app.blade.php` (remplacées par les pages Vue/Inertia, aucun contrôleur ne les utilisait) ;
- `build_error.txt`, journal de build local temporaire (contenait des chemins locaux) ;
- workflows GitHub du dépôt *laravel/framework* (`issues`, `pull-requests`, `update-changelog`), sans rapport avec ce projet.

### Ajouté

- `.nvmrc` (Node 22) pour éviter les échecs de build Vite avec un Node trop ancien ;
- entrées `.gitignore` : `.env.*` (sauf `.env.example`), `build_error.txt`, bases SQLite locales.

## [1.0.0] — Import initial

- Application Laravel 12 + Vue 3/Inertia pour la gestion des collectes de lait Colaimo :
  fournisseurs, collectes, tableau de bord, contrôle qualité par seuils, API Sanctum.
