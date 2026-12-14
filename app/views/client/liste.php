<?php

$pageTitle = 'Liste des clients';
$clients = is_array($clients ?? null) ? $clients : [];

require __DIR__ . '/../includes/header.php';

?>

<section class="gb-page">

    <div class="gb-page-header">
        <div>
            <h1>Liste des clients</h1>
            <p class="gb-subtitle">
                Consultez les voyageurs enregistrés et accédez à leur fiche complète.
            </p>
        </div>
        <a href="/gestion/clients/ajout" class="gb-btn gb-btn-primary">
            + Nouveau client
        </a>
    </div>

    <section class="gb-card">

        <!-- Barre d'outils : recherche -->
        <div class="gb-toolbar">
            <label class="gb-search-box" aria-label="Rechercher un client">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16" aria-hidden="true">
                    <circle cx="10.8" cy="10.8" r="6.3"></circle>
                    <path d="m16 16 4.5 4.5"></path>
                </svg>
                <input
                    type="search"
                    id="rechercheClient"
                    class="gb-search-input"
                    placeholder="Rechercher un nom ou un identifiant..."
                >
            </label>

            <span class="gb-muted gb-mono" id="compteurClients">
                <?= count($clients) ?> client(s)
            </span>
        </div>

        <!-- Tableau allégé des clients -->
        <div class="gb-table-wrap">
            <table class="gb-table" id="tableClients">
                <thead>
                    <tr>
                        <th>Identifiant</th>
                        <th>Nom complet</th>
                        <th class="gb-text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($clients)): ?>
                        <tr>
                            <td colspan="3" class="gb-empty-cell">
                                Aucun client enregistré pour le moment.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($clients as $c): ?>
                            <?php
                                $idClient = (int) ($c['id_client'] ?? 0);
                                $nomClient = (string) ($c['nom'] ?? '');
                            ?>
                            <tr
                                class="gb-client-row"
                                data-search="<?= htmlspecialchars(strtolower('clt-' . $idClient . ' ' . $nomClient)) ?>"
                            >
                                <td>
                                    <span class="gb-mono gb-strong">#CLT-<?= $idClient ?></span>
                                </td>

                                <td>
                                    <strong><?= htmlspecialchars($nomClient) ?></strong>
                                </td>

                                <td class="gb-text-right">
                                    <div class="gb-actions-group gb-inline-actions">
                                        <a
                                            href="/gestion/clients/<?= $idClient ?>"
                                            class="gb-btn gb-btn-secondary gb-btn-sm"
                                        >
                                            Voir plus
                                        </a>

                                        <a
                                            href="/gestion/clients/update/<?= $idClient ?>"
                                            class="gb-btn gb-btn-secondary gb-btn-sm"
                                        >
                                            Modifier
                                        </a>

                                        <form
                                            action="/gestion/clients/delete/<?= $idClient ?>"
                                            method="POST"
                                            class="form-delete-client gb-inline-form"
                                        >
                                            <button type="submit" class="gb-btn gb-btn-danger gb-btn-sm">
                                                Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="gb-table-footer gb-muted">
            <span>Répertoire voyageurs</span>
            <span>Gare Brousse</span>
        </div>

    </section>

</section>

<script>
(function () {
    const input = document.getElementById('rechercheClient');
    const rows = document.querySelectorAll('.gb-client-row');
    const compteur = document.getElementById('compteurClients');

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
            compteur.textContent = visibles + ' client(s)';
        }
    });
})();
</script>
<script src="/js/clients.js" defer></script>

<?php require __DIR__ . '/../includes/footer.php'; ?>