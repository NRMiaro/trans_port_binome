<?php
$pageTitle = $pageTitle ?? 'Gare Brousse';
$currentPage = basename($_SERVER['PHP_SELF']);
function navActive(string $page, string $currentPage): string {
    return $page === $currentPage ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> | Gare Brousse</title>

    <!-- Ton CSS global existant -->
    <link rel="stylesheet" href="assets/style.css">

    <!-- Styles propres à l'interface Gare Brousse -->
    <link rel="stylesheet" href="assets/css/gare-brousse.css">
</head>
<body>
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="depart.php" aria-label="Gare Brousse - accueil">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" role="img">
                    <rect x="5" y="3" width="14" height="17" rx="2"></rect>
                    <path d="M8 7h8M8 11h8M8 15h3M9 20v2m6-2v2"></path>
                </svg>
            </span>
            <span>Gare Brousse</span>
        </a>

        <nav class="main-nav" aria-label="Navigation principale">
            <a class="<?= navActive('depart.php', $currentPage) ?> <?= navActive('detail-depart.php', $currentPage) ?>" href="depart.php">Départs</a>
            <a class="<?= navActive('itineraires.php', $currentPage) ?>" href="itineraires.php">Itinéraires</a>
            <a class="<?= navActive('vehicules.php', $currentPage) ?>" href="vehicules.php">Véhicules</a>
            <a class="<?= navActive('vehicules.php', $currentPage) ?>" href="/reservation">Réservations</a>
        </nav>
    </div>
</header>

<main class="page-container">
