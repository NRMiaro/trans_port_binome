<?php

$pageTitle = 'Départs du jour';
$liste_depart = is_array($liste ?? null) ? $liste : [];

require __DIR__ . '/../includes/header.php';

/**
 * Formate une date/heure en format 24h lisible.
 */
$formaterDateHeure = static function (?string $dateStr): array {
    if (!$dateStr) {
        return ['date' => '—', 'heure' => '—'];
    }
    $ts = strtotime($dateStr);
    if ($ts === false) {
        return ['date' => $dateStr, 'heure' => '—'];
    }
    return [
        'date'  => date('d/m/Y', $ts),
        'heure' => date('H:i', $ts),
    ];
};

?>

<section class="gb-page">

    <div class="gb-page-header">
        <div>
            <h1>Liste des départs</h1>
            <p class="gb-subtitle">
                Suivi des départs planifiés, véhicules affectés et disponibilité des places.
            </p>
        </div>
        <a href="/depart/ajout" class="gb-btn gb-btn-primary">
            + Nouveau départ
        </a>
    </div>

    <section class="gb-card">

        <!-- Barre d'outils : filtre par catégorie + recherche -->
        <div class="gb-toolbar">
            <div class="gb-filter-pills" role="group" aria-label="Filtrer par catégorie">
                <button type="button" class="gb-pill active" data-filter-cat="all">
                    Tous <span class="gb-pill-count"><?= count($liste_depart) ?></span>
                </button>
                <button type="button" class="gb-pill" data-filter-cat="1">
                    Catégorie 1
                </button>
                <button type="button" class="gb-pill" data-filter-cat="2">
                    Catégorie 2
                </button>
            </div>

            <label class="gb-search-box" aria-label="Rechercher un départ">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16" aria-hidden="true">
                    <circle cx="10.8" cy="10.8" r="6.3"></circle>
                    <path d="m16 16 4.5 4.5"></path>
                </svg>
                <input
                    type="search"
                    id="rechercheDepart"
                    class="gb-search-input"
                    placeholder="Rechercher une ville, un véhicule, une catégorie..."
                >
            </label>
        </div>

        <!-- Tableau des départs -->
        <div class="gb-table-wrap">
            <table class="gb-table" id="tableDeparts">
                <thead>
                    <tr>
                        <th>Départ</th>
                        <th>Itinéraire</th>
                        <th>Véhicule</th>
                        <th>Places restantes</th>
                        <th>Catégorie</th>
                        <th>Heure</th>
                        <th class="gb-text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($liste_depart)): ?>
                        <tr>
                            <td colspan="7" class="gb-empty-cell">
                                Aucun départ enregistré pour le moment.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($liste_depart as $depart): ?>
                            <?php
                                $idDepart     = (int) ($depart['id_depart'] ?? 0);
                                $idCategorie  = (string) ($depart['id_categorie'] ?? '');
                                $dt           = $formaterDateHeure($depart['date_depart'] ?? null);

                                $libelleItineraire = $depart['libelle_itineraire']
                                    ?? ((($depart['lieu_depart'] ?? '') !== '' && ($depart['lieu_arrivee'] ?? '') !== '')
                                        ? $depart['lieu_depart'] . ' → ' . $depart['lieu_arrivee']
                                        : 'Itinéraire #' . ($depart['id_itineraire'] ?? ''));

                                $nomVehicule   = (string) ($depart['vehicule'] ?? ('Véhicule #' . ($depart['id_vehicule'] ?? '')));
                                $nomCategorie  = (string) ($depart['categorie'] ?? ('Catégorie #' . $idCategorie));

                                $placesRestantes = isset($depart['places_restantes']) ? (int) $depart['places_restantes'] : null;
                                $capacite        = isset($depart['capacite']) ? (int) $depart['capacite'] : null;

                                $badgeClass = 'gb-badge-open';
                                if ($placesRestantes !== null) {
                                    if ($placesRestantes <= 0) {
                                        $badgeClass = 'gb-badge-full';
                                    } elseif ($placesRestantes <= 3) {
                                        $badgeClass = 'gb-badge-boarding';
                                    }
                                }
                            ?>
                            <tr
                                class="gb-depart-row"
                                data-cat="<?= htmlspecialchars($idCategorie) ?>"
                                data-search="<?= htmlspecialchars(strtolower(
                                    'dep-' . $idDepart . ' ' .
                                    $libelleItineraire . ' ' .
                                    $nomVehicule . ' ' .
                                    $nomCategorie . ' ' .
                                    ($depart['date_depart'] ?? '')
                                )) ?>"
                            >
                                <td>
                                    <div class="gb-mono gb-strong">#DEP-<?= $idDepart ?></div>
                                    <div class="gb-muted"><?= htmlspecialchars($dt['date']) ?></div>
                                </td>

                                <td>
                                    <strong><?= htmlspecialchars((string) $libelleItineraire) ?></strong>
                                </td>

                                <td>
                                    <span><?= htmlspecialchars($nomVehicule) ?></span>
                                </td>

                                <td>
                                    <?php if ($placesRestantes !== null && $capacite !== null): ?>
                                        <span class="gb-badge <?= $badgeClass ?> gb-mono">
                                            <?= $placesRestantes ?> / <?= $capacite ?> places
                                        </span>
                                    <?php else: ?>
                                        <span class="gb-muted">—</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <span class="gb-badge gb-badge-open">
                                        <?= htmlspecialchars($nomCategorie) ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="gb-mono gb-strong"><?= htmlspecialchars($dt['heure']) ?></span>
                                </td>

                                <td class="gb-text-right">
                                    <div class="gb-actions-group">
                                        <a
                                            href="/depart/detail/<?= $idDepart ?>"
                                            class="gb-btn gb-btn-secondary gb-btn-sm"
                                        >
                                            Voir détail
                                        </a>
                                        <a
                                            href="/depart/modification/<?= $idDepart ?>"
                                            class="gb-btn gb-btn-secondary gb-btn-sm"
                                        >
                                            Modifier
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="gb-table-footer gb-muted">
            <span id="compteurDeparts"><?= count($liste_depart) ?> départ(s) affiché(s)</span>
            <span>Horaires au format 24h</span>
        </div>

    </section>

</section>

<script>
(function () {
    const input = document.getElementById('rechercheDepart');
    const pills = document.querySelectorAll('[data-filter-cat]');
    const rows = document.querySelectorAll('.gb-depart-row');
    const compteur = document.getElementById('compteurDeparts');

    let activeCat = 'all';

    function filtrer() {
        const query = (input ? input.value : '').trim().toLowerCase();
        let visibles = 0;

        rows.forEach((row) => {
            const cat = row.getAttribute('data-cat') || '';
            const haystack = row.getAttribute('data-search') || '';
            const matchCat = activeCat === 'all' || cat === activeCat;
            const matchText = query === '' || haystack.includes(query);
            const show = matchCat && matchText;

            row.style.display = show ? '' : 'none';
            if (show) visibles++;
        });

        if (compteur) {
            compteur.textContent = visibles + ' départ(s) affiché(s)';
        }
    }

    pills.forEach((pill) => {
        pill.addEventListener('click', () => {
            pills.forEach((p) => p.classList.remove('active'));
            pill.classList.add('active');
            activeCat = pill.getAttribute('data-filter-cat') || 'all';
            filtrer();
        });
    });

    if (input) {
        input.addEventListener('input', filtrer);
    }
})();
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>