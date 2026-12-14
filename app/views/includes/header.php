<?php

$pageTitle = $pageTitle ?? 'Gare Brousse';

// Récupération de l'utilisateur depuis la session FlightPHP
$utilisateur = Flight::session()->get('utilisateur') ?? ($_SESSION['utilisateur'] ?? null);
$estConnecte = !empty($utilisateur);
$roleUtilisateur = is_array($utilisateur) ? ($utilisateur['role'] ?? 'Voyageur') : 'Voyageur';

// Détection de la route actuelle
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$currentPath = rtrim($currentPath, '/') ?: '/';

// Détection de l'onglet actif
$isActive = static function (string $path) use ($currentPath): bool {
    return $currentPath === $path ||
           ($path !== '/' && str_starts_with($currentPath, $path . '/'));
};

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle) ?> | Gare Brousse</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Afacad+Flux:wght@600;700&family=Commissioner:wght@400;500;600&family=Source+Code+Pro:wght@500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/style.css">
</head>

<body>

<header class="gb-header">
    <div class="gb-container gb-header-inner">
        <!-- IDENTITÉ -->
        <a class="gb-brand" href="/accueil">
            <span class="gb-brand-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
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
                href="/accueil"
                class="<?= $isActive('/accueil') ? 'active' : '' ?>"
                <?= $isActive('/accueil') ? 'aria-current="page"' : '' ?>
            >
                Itinéraires
            </a>
            <a
                href="/reservation"
                class="<?= $isActive('/reservation') ? 'active' : '' ?>"
                <?= $isActive('/reservation') ? 'aria-current="page"' : '' ?>
            >
                Réservations
            </a>
            <?php if ($estConnecte && strtolower((string) $roleUtilisateur) === 'gestionnaire'): ?>
                <a
                    href="/gestion/clients"
                    class="<?= $isActive('/gestion') ? 'active' : '' ?>"
                    <?= $isActive('/gestion') ? 'aria-current="page"' : '' ?>
                >
                    Clients
                </a>
            <?php endif; ?>
        </nav>

        <!-- MODE / CONNEXION -->
        <div class="gb-header-actions">
            <?php if ($estConnecte): ?>
                <span class="gb-mode-pill"><?= htmlspecialchars((string) $roleUtilisateur) ?></span>
                <a class="gb-btn gb-btn-secondary" href="/logout">Se déconnecter</a>
            <?php else: ?>
                <a class="gb-btn gb-btn-secondary" href="/">Se connecter</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="gb-container gb-main">