<?php

$pageTitle = 'Réserver — Itinéraires';
$liste_itineraire = is_array($liste ?? null) ? $liste : [];

require __DIR__ . '/../includes/header.php';

?>

<section class="gb-page">

    <div class="gb-page-header">
        <div>
            <h1>Choisir un itinéraire</h1>
            <p class="gb-subtitle">
                Sélectionnez une liaison pour consulter les départs ouverts à la réservation.
            </p>
        </div>
        <a href="/depart" class="gb-btn gb-btn-secondary">
            Voir tous les départs
        </a>
    </div>

    <section class="gb-card">
        <div class="gb-toolbar">
            <label class="gb-search-box" aria-label="Rechercher un itinéraire">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16" aria-hidden="true">
                    <circle cx="10.8" cy="10.8" r="6.3"></circle>
                    <path d="m16 16 4.5 4.5"></path>
                </svg>
                <input
                    type="search"
                    id="rechercheItineraireResa"
                    class="gb-search-input"
                    placeholder="Rechercher une ville de départ ou d'arrivée..."
                >
            </label>

            <span class="gb-muted gb-mono" id="compteurItinerairesResa">
                <?= count($liste_itineraire) ?> itinéraire(s)
            </span>
        </div>

        <div class="gb-table-wrap">
            <table class="gb-table" id="tableItinerairesResa">
                <thead>
                    <tr>
                        <th>Identifiant</th>
                        <th>Itinéraire</th>
                        <th class="gb-text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($liste_itineraire)): ?>
                        <tr>
                            <td colspan="3" class="gb-empty-cell">
                                Aucun itinéraire disponible pour le moment.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($liste_itineraire as $itineraire): ?>
                            <?php
                                $idIti = (int) ($itineraire['id_itineraire'] ?? 0);
                                $lieuDepart = (string) ($itineraire['lieu_depart'] ?? '');
                                $lieuArrivee = (string) ($itineraire['lieu_arrivee'] ?? '');
                            ?>
                            <tr
                                class="gb-iti-resa-row"
                                data-search="<?= htmlspecialchars(strtolower('iti-' . $idIti . ' ' . $lieuDepart . ' ' . $lieuArrivee)) ?>"
                            >
                                <td>
                                    <span class="gb-mono gb-strong">#ITI-<?= $idIti ?></span>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($lieuDepart) ?> → <?= htmlspecialchars($lieuArrivee) ?></strong>
                                </td>
                                <td class="gb-text-right">
                                    <a
                                        href="/depart/<?= $idIti ?>"
                                        class="gb-btn gb-btn-primary gb-btn-sm"
                                    >
                                        Voir les départs
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</section>

<script>
(function () {
    const input = document.getElementById('rechercheItineraireResa');
    const rows = document.querySelectorAll('.gb-iti-resa-row');
    const compteur = document.getElementById('compteurItinerairesResa');

    if (!input) return;

    input.addEventListener('input', () => {
        const q = input.value.trim().toLowerCase();
        let visibles = 0;

        rows.forEach((row) => {
            const haystack = row.getAttribute('data-search') || '';
            const show = q === '' || haystack.includes(q);
            row.style.display = show ? '' : 'none';
            if (show) visibles++;
        });

        if (compteur) {
            compteur.textContent = visibles + ' itinéraire(s)';
        }
    });
})();
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>