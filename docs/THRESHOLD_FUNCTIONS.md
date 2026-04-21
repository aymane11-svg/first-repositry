# Fonctions Threshold - Documentation

## Vue d'ensemble

Le système Threshold fournit des fonctions utilitaires avancées pour gérer les seuils de qualité du lait dans l'application Colaimo.

## Classes principales

### 1. QualityThreshold (Modèle)
Classe Eloquent étendue avec des méthodes de validation et de gestion des seuils.

### 2. ThresholdHelper (Helper)
Classe utilitaire statique pour les opérations courantes sur les seuils.

## Fonctions disponibles

### Création de seuils

#### `ThresholdHelper::create(array $data)`
Crée un seuil de qualité avec validation automatique.

```php
use App\Helpers\ThresholdHelper;

$threshold = ThresholdHelper::create([
    'name' => 'Mon Seuil',
    'temperature_min' => 2.0,
    'temperature_max' => 6.0,
    'acidite_min' => 6.4,
    'acidite_max' => 7.2,
    'bacteries_max' => 50000,
    'matiere_grasse_min' => 3.0,
    'proteines_min' => 2.8,
    'lactose_min' => 4.3,
    'is_active' => false
]);
```

#### `ThresholdHelper::createPreset(string $type)`
Crée un seuil prédéfini (premium, standard, basic).

```php
// Types disponibles: 'premium', 'standard', 'basic'
$threshold = ThresholdHelper::createPreset('premium');
```

### Validation

#### `ThresholdHelper::validateCollecte(Collecte $collecte)`
Valide une collecte contre le seuil actif.

```php
$result = ThresholdHelper::validateCollecte($collecte);

// Résultat:
// [
//     'valid' => true/false,
//     'score' => 85,
//     'issues' => ['Température trop élevée: 7.5°C (max: 6.0°C)'],
//     'status' => 'Good',
//     'threshold_used' => 'Premium'
// ]
```

#### `ThresholdHelper::isValidData(array $data)`
Vérifie si les données du seuil sont valides.

```php
$valid = ThresholdHelper::isValidData($data);
```

#### `ThresholdHelper::getValidationErrors(array $data)`
Récupère les erreurs de validation.

```php
$errors = ThresholdHelper::getValidationErrors($data);
// ['La température minimale doit être inférieure à la température maximale']
```

### Gestion des seuils

#### `ThresholdHelper::getAll()`
Récupère tous les seuils triés par statut actif.

```php
$thresholds = ThresholdHelper::getAll();
```

#### `ThresholdHelper::activate(int $thresholdId)`
Active un seuil spécifique (désactive les autres).

```php
$threshold = ThresholdHelper::activate(1);
```

#### `ThresholdHelper::deactivateAll()`
Désactive tous les seuils.

```php
ThresholdHelper::deactivateAll();
```

### Rapports et statistiques

#### `ThresholdHelper::generateComplianceReport()`
Génère un rapport complet de conformité.

```php
$report = ThresholdHelper::generateComplianceReport();

// Structure du rapport:
// [
//     'threshold_name' => 'Premium',
//     'total_collectes' => 150,
//     'conformes' => 120,
//     'non_conformes' => 30,
//     'moyenne_score' => 87.5,
//     'details' => [...]
// ]
```

#### `ThresholdHelper::getAverageScoreForFournisseur(int $fournisseurId)`
Calcule le score moyen pour un fournisseur.

```php
$averageScore = ThresholdHelper::getAverageScoreForFournisseur(1);
```

## API Endpoints

### Création de seuils prédéfinis
```
POST /api/quality/thresholds/preset/{type}
```
Types: `premium`, `standard`, `basic`

### Activation de seuil
```
POST /api/quality/thresholds/{id}/activate
```

### Rapport de conformité
```
GET /api/quality/compliance-report
```

### Validation de collecte
```
POST /api/quality/validate-collecte/{collecte}
```

## Exemples d'utilisation

### 1. Créer et activer un seuil premium
```php
$threshold = ThresholdHelper::createPreset('premium');
ThresholdHelper::activate($threshold->id);
```

### 2. Valider toutes les collectes d'un fournisseur
```php
$collectes = Collecte::where('fournisseur_id', 1)->get();
$results = [];

foreach ($collectes as $collecte) {
    $results[] = ThresholdHelper::validateCollecte($collecte);
}
```

### 3. Générer un rapport mensuel
```php
$report = ThresholdHelper::generateComplianceReport();

// Envoyer par email ou sauvegarder
```

## Gestion des erreurs

Toutes les fonctions lèvent des `InvalidArgumentException` pour les données invalides:

```php
try {
    $threshold = ThresholdHelper::create($invalidData);
} catch (InvalidArgumentException $e) {
    // Gérer l'erreur: $e->getMessage()
}
```

## Seuils prédéfinis

| Type | Température | Acidité | Bactéries max | Matière grasse min |
|------|-------------|---------|---------------|-------------------|
| Premium | 2.0-6.0°C | 6.4-6.8 | 10,000 | 3.5% |
| Standard | 2.0-7.0°C | 6.2-7.0 | 50,000 | 3.0% |
| Basic | 2.0-8.0°C | 6.0-7.2 | 100,000 | 2.8% |

## Performance

- Validation optimisée avec cache des seuils actifs
- Requêtes groupées pour les rapports
- Index recommandés sur `is_active` et `score_qualite`
