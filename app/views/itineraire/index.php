<?php

$pageTitle = 'Itinéraires proposés';
$recherche = $recherche ?? ($_GET['q'] ?? '');
$itineraires = $itineraires ?? [];

require __DIR__ . '/../includes/header.php';

?>

<section class="gb-page">

    <div class="gb-page-header">
        <div>
            <h1>Itinéraires proposés</h1>
            <p class="gb-subtitle">
                Découvrez les différentes destinations desservies par notre service de taxi-brousse.
            </p>
        </div>
        <a href="/depart" class="gb-btn gb-btn-primary">Voir les départs</a>
    </div>

    <section class="gb-card">

        <!-- Barre de recherche -->
        <form class="gb-toolbar" method="get" action="/accueil">
            <label class="gb-search-box" aria-label="Rechercher un itinéraire">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16" aria-hidden="true">
                    <circle cx="10.8" cy="10.8" r="6.3"></circle>
                    <path d="m16 16 4.5 4.5"></path>
                </svg>
                <input
                    type="search"
                    name="q"
                    value="<?= htmlspecialchars((string) $recherche) ?>"
                    placeholder="Rechercher une ville ou un identifiant..."
                    class="gb-search-input">
            </label>

            <?php if ($recherche !== ''): ?>
                <a href="/accueil" class="gb-btn gb-btn-secondary">Réinitialiser</a>
            <?php endif; ?>

            <span class="gb-muted gb-mono">
                <?= count($itineraires) ?> itinéraire(s) trouvé(s)
            </span>
        </form>

        <!-- Tableau des itinéraires -->
        <div class="gb-table-wrap">
            <table class="gb-table">
                <thead>
                    <tr>
                        <th>Identifiant</th>
                        <th>Lieu de départ</th>
                        <th>Lieu d'arrivée</th>
                        <th class="gb-text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($itineraires)): ?>
                        <tr>
                            <td colspan="4" class="gb-empty-cell">
                                Aucun itinéraire trouvé.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($itineraires as $itineraire): ?>
                            <?php $idIti = (string) ($itineraire['id_itineraire'] ?? ''); ?>
                            <tr>
                                <td>
                                    <span class="gb-mono">
                                        #ITI-<?= htmlspecialchars($idIti) ?>
                                    </span>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars((string) ($itineraire['lieu_depart'] ?? '')) ?></strong>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars((string) ($itineraire['lieu_arrivee'] ?? '')) ?></strong>
                                </td>
                                <td class="gb-text-right">
                                    <a href="/detail/itineraire/<?= urlencode($idIti) ?>" class="gb-btn gb-btn-secondary gb-btn-sm">
                                        Voir les trajets
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="gb-table-footer gb-muted">
            <span><?= count($itineraires) ?> itinéraire(s) affiché(s)</span>
            <span>Antananarivo · Réseau national</span>
        </div>

    </section>

</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>