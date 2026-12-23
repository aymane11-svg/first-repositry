<?php

/**
 * Crée la base de données MySQL de l'application (par défaut : « colaimo »).
 *
 * Les paramètres (DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD)
 * sont lus depuis les variables d'environnement, sinon depuis le fichier
 * .env à la racine du projet, sinon depuis les valeurs par défaut.
 *
 * Usage :
 *   php scripts/create_database.php
 */

declare(strict_types=1);

// --- Lecture d'un éventuel fichier .env à la racine du projet -------------
$envFile = dirname(__DIR__).'/.env';
$envValues = [];

if (is_file($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);

        if ($line === '' || str_starts_with($line, '#') || ! str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);
        $envValues[trim($key)] = trim($value, " \t\"'");
    }
}

$config = static function (string $key, string $default) use ($envValues): string {
    $value = getenv($key);

    if ($value === false || $value === '') {
        $value = $envValues[$key] ?? $default;
    }

    return (string) $value;
};

$host = $config('DB_HOST', '127.0.0.1');
$port = $config('DB_PORT', '3306');
$database = $config('DB_DATABASE', 'colaimo');
$username = $config('DB_USERNAME', 'root');
$password = $config('DB_PASSWORD', '');

// Le nom de la base est inséré dans le SQL : on le valide strictement.
if (! preg_match('/^[A-Za-z0-9_]+$/', $database)) {
    fwrite(STDERR, "Nom de base de données invalide : « {$database} » (lettres, chiffres et _ uniquement).\n");
    exit(1);
}

try {
    $pdo = new PDO(
        "mysql:host={$host};port={$port}",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    echo "Base de données « {$database} » créée (ou déjà existante) sur {$host}:{$port}.\n";
    echo "Pensez à renseigner DB_DATABASE={$database} dans votre .env, puis lancez : php artisan migrate\n";
} catch (PDOException $e) {
    fwrite(STDERR, "Erreur : {$e->getMessage()}\n");
    exit(1);
}
