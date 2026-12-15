<?php

$dep = is_array($depart ?? null) ? $depart : [];
$clients = is_array($liste ?? null) ? $liste : [];

$idDepart = (int) ($dep['id_depart'] ?? 0);
$pageTitle = 'Réservation — Départ #DEP-' . $idDepart;

require __DIR__ . '/../includes/header.php';

$lieuDepart = (string) ($dep['lieu_depart'] ?? '—');
$lieuArrivee = (string) ($dep['lieu_arriver'] ?? ($dep['lieu_arrivee'] ?? '—'));
$vehicule = (string) ($dep['vehicule'] ?? '—');

$dateRaw = (string) ($dep['date_depart'] ?? '');
$dateFormatee = ($dateRaw !== '' && strtotime($dateRaw) !== false)
    ? date('d/m/Y', strtotime($dateRaw))
    : ($dateRaw !== '' ? $dateRaw : '—');

$heureRaw = (string) ($dep['heure_depart'] ?? '');
$heureFormatee = ($heureRaw !== '' && strtotime($heureRaw) !== false)
    ? date('H:i', strtotime($heureRaw))
    : ($heureRaw !== '' ? substr($heureRaw, 0, 5) : '—');

$placesRestantes = max(0, (int) ($dep['places_restantes'] ?? 0));
$capacite = isset($dep['capacite']) ? (int) $dep['capacite'] : null;

?>

<section class="gb-page">

    <div class="gb-page-header">
        <div>
            <div class="gb-detail-kicker">
                <span class="gb-mono gb-strong">#DEP-<?= $idDepart ?></span>
                <span class="gb-badge <?= $placesRestantes > 0 ? 'gb-badge-open' : 'gb-badge-full' ?> gb-mono">
                    <?php if ($capacite !== null): ?>
                        <?= $placesRestantes ?> / <?= $capacite ?> places
                    <?php else: ?>
                        <?= $placesRestantes ?> place(s) restante(s)
                    <?php endif; ?>
                </span>
            </div>
            <h1>Formulaire de réservation</h1>
            <p class="gb-subtitle">
                <?= htmlspecialchars($lieuDepart) ?> → <?= htmlspecialchars($lieuArrivee) ?>
                · <span class="gb-mono"><?= htmlspecialchars($dateFormatee) ?> à <?= htmlspecialchars($heureFormatee) ?></span>
            </p>
        </div>

        <a href="/depart" class="gb-btn gb-btn-secondary">
            Retour aux départs
        </a>
    </div>

    <div class="gb-detail-grid">

        <!-- Récapitulatif du départ -->
        <section class="gb-card">
            <h2>Informations du départ</h2>
            <dl class="gb-detail-list">
                <div class="gb-detail-row">
                    <dt>Trajet</dt>
                    <dd><strong><?= htmlspecialchars($lieuDepart) ?> → <?= htmlspecialchars($lieuArrivee) ?></strong></dd>
                </div>
                <div class="gb-detail-row">
                    <dt>Véhicule</dt>
                    <dd><?= htmlspecialchars($vehicule) ?></dd>
                </div>
                <div class="gb-detail-row">
                    <dt>Date</dt>
                    <dd class="gb-mono"><?= htmlspecialchars($dateFormatee) ?></dd>
                </div>
                <div class="gb-detail-row">
                    <dt>Heure</dt>
                    <dd class="gb-mono gb-strong"><?= htmlspecialchars($heureFormatee) ?></dd>
                </div>
                <div class="gb-detail-row">
                    <dt>Places restantes</dt>
                    <dd class="gb-mono gb-strong">
                        <?php if ($capacite !== null): ?>
                            <?= $placesRestantes ?> / <?= $capacite ?> places
                        <?php else: ?>
                            <?= $placesRestantes ?> place(s)
                        <?php endif; ?>
                    </dd>
                </div>
            </dl>
        </section>

        <!-- Formulaire de réservation -->
        <section class="gb-card">
            <h2>Nouvelle réservation</h2>

            <?php if ($placesRestantes <= 0): ?>
                <div class="gb-alert gb-alert-error" role="alert">
                    Aucune place disponible pour ce départ.
                </div>
            <?php else: ?>
                <form action="/reservation/ajouter" method="POST" class="gb-form">

                    <input type="hidden" name="id_depart" value="<?= $idDepart ?>">

                    <div class="gb-form-group">
                        <label for="nombre_places" class="gb-label">Nombre de places</label>
                        <input
                            type="number"
                            name="nombre_places"
                            id="nombre_places"
                            class="gb-input"
                            min="1"
                            max="<?= $placesRestantes ?>"
                            value="1"
                            required
                        >
                        <span class="gb-muted">Maximum disponible : <?= $placesRestantes ?> place(s)</span>
                    </div>

                    <div class="gb-form-group">
                        <label for="recherche" class="gb-label">Rechercher un client</label>
                        <input
                            type="search"
                            id="recherche"
                            class="gb-input"
                            placeholder="Nom ou téléphone"
                            autocomplete="off"
                        >
                        <div id="resultat" class="gb-search-results" aria-live="polite"></div>
                    </div>

                    <div class="gb-form-group">
                        <label for="id_client" class="gb-label">Client</label>
                        <select name="id_client" id="id_client" class="gb-select" required>
                            <option value="">-- Choisir un client --</option>
                            <?php foreach ($clients as $c): ?>
                                <?php
                                    $idCli = (int) ($c['id_client'] ?? 0);
                                    $nomCli = (string) ($c['nom'] ?? '');
                                    $telCli = (string) ($c['telephone'] ?? '');
                                ?>
                                <option value="<?= $idCli ?>">
                                    <?= htmlspecialchars($nomCli) ?><?= $telCli !== '' ? ' (' . htmlspecialchars($telCli) . ')' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="gb-form-actions">
                        <a href="/depart" class="gb-btn gb-btn-secondary">Annuler</a>
                        <button type="submit" class="gb-btn gb-btn-primary">Réserver</button>
                    </div>

                </form>
            <?php endif; ?>
        </section>

    </div>

</section>

<script src="/js/recherche-client.js" defer></script>

<?php require __DIR__ . '/../includes/footer.php'; ?>