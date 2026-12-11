<?php

$pageTitle = $pageTitle ?? 'Gare Brousse';

// Récupération de l'utilisateur depuis la session FlightPHP
$utilisateur = Flight::session()->get('utilisateur');

$estConnecte = !empty($utilisateur);

// Détection de la route actuelle
$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$currentPath = rtrim($currentPath, '/') ?: '/';

// Détection de l'onglet actif
$isActive = static function (string $path) use ($currentPath): bool {
    return $currentPath === $path ||
           str_starts_with($currentPath, $path . '/');
};

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle) ?> | Gare Brousse</title>

    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="assets/css/gare-brousse.css">
</head>

<body>

<header class="gb-header">

    <div class="gb-header-inner">

        <!-- IDENTITÉ -->
        <a class="gb-brand" href="/accueil">
            <span class="gb-brand-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                    <rect x="5" y="3" width="14" height="17" rx="2"></rect>
                    <path d="M8 7h8M8 11h8M8 15h3M9 20v2m6-2v2"></path>
                </svg>
            </span>
            <span>Gare Brousse</span>
        </a>

        <!-- NAVIGATION PRINCIPALE -->
        <nav class="gb-navigation" aria-label="Navigation principale">
            <a
                href="/depart"
                class="<?= $isActive('/depart') ? 'active' : '' ?>"
                <?= $isActive('/depart') ? 'aria-current="page"' : '' ?>
            >
                Départs
            </a>
            <a
                href="/itineraires"
                class="<?= $isActive('/itineraires') ? 'active' : '' ?>"
                <?= $isActive('/itineraires') ? 'aria-current="page"' : '' ?>
            >
                Itinéraires
            </a>
            <!-- <a
                href="/vehicules"
                class="<?= $isActive('/vehicules') ? 'active' : '' ?>"
                <?= $isActive('/vehicules') ? 'aria-current="page"' : '' ?>
            >
                Véhicules
            </a> -->
            <a
                href="/reservation"
                class="<?= $isActive('/reservation') ? 'active' : '' ?>"
                <?= $isActive('/reservation') ? 'aria-current="page"' : '' ?>
            >
                Réservationsx
            </a>
        </nav>

        <!-- SÉLECTEUR DE PROFIL -->
        <div class="gb-profile-switch">
            <a
                href="/itineraires"
                class="gb-profile-option <?= !$estConnecte ? 'active' : '' ?>"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="8" r="3"></circle>
                    <path d="M5 20c0-4 3-6 7-6s7 2 7 6"></path>
                </svg>
                Voyageur
            </a>
            <a
                href="/accueil"
                class="gb-profile-option <?= $estConnecte ? 'active' : '' ?>"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <rect x="3" y="7" width="18" height="13" rx="2"></rect>
                    <path d="M8 7V4h8v3M8 12h8M8 16h4"></path>
                </svg>
                Gestionnaire
            </a>
        </div>
    </div>
</header>

<main class="page-container">