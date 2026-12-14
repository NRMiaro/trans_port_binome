<?php

$detail = is_array($liste ?? null) ? $liste : [];
$prix_unitaire = is_array($prix ?? null) ? $prix : null;

$idDepart = (int) ($detail['id_depart'] ?? 0);
$pageTitle = 'Détail du départ #DEP-' . $idDepart;

require __DIR__ . '/../includes/header.php';

$lieuDepart = (string) ($detail['lieu_depart'] ?? '—');
$lieuArrivee = (string) ($detail['lieu_arriver'] ?? ($detail['lieu_arrivee'] ?? '—'));
$vehicule = (string) ($detail['vehicule'] ?? '—');
$categorie = (string) ($detail['categorie'] ?? '—');

$dateRaw = (string) ($detail['date_depart'] ?? '');
$dateFormatee = $dateRaw !== '' && strtotime($dateRaw) !== false
    ? date('d/m/Y', strtotime($dateRaw))
    : ($dateRaw !== '' ? $dateRaw : '—');

$heureRaw = (string) ($detail['heure_depart'] ?? '');
$heureFormatee = $heureRaw !== '' && strtotime($heureRaw) !== false
    ? date('H:i', strtotime($heureRaw))
    : ($heureRaw !== '' ? substr($heureRaw, 0, 5) : '—');

$placesRestantes = isset($detail['places_restantes']) ? (int) $detail['places_restantes'] : null;
$capacite = isset($detail['capacite']) ? (int) $detail['capacite'] : null;
$placesReservees = isset($detail['places_reservees']) ? (int) $detail['places_reservees'] : null;

$montantPrix = isset($prix_unitaire['prix_unitaire'])
    ? number_format((float) $prix_unitaire['prix_unitaire'], 0, ',', ' ') . ' Ar'
    : 'Prix indisponible';

$badgeClass = 'gb-badge-open';
$libelleStatut = 'Places disponibles';
if ($placesRestantes !== null) {
    if ($placesRestantes <= 0) {
        $badgeClass = 'gb-badge-full';
        $libelleStatut = 'Complet';
    } elseif ($placesRestantes <= 3) {
        $badgeClass = 'gb-badge-boarding';
        $libelleStatut = 'Embarquement';
    }
}

?>

<section class="gb-page">

    <div class="gb-page-header">
        <div>
            <div class="gb-detail-kicker">
                <span class="gb-mono gb-strong">#DEP-<?= $idDepart ?></span>
                <span class="gb-badge <?= $badgeClass ?>"><?= htmlspecialchars($libelleStatut) ?></span>
            </div>
            <h1><?= htmlspecialchars($lieuDepart) ?> → <?= htmlspecialchars($lieuArrivee) ?></h1>
            <p class="gb-subtitle">
                Départ prévu le <strong class="gb-mono"><?= htmlspecialchars($dateFormatee) ?></strong>
                à <strong class="gb-mono"><?= htmlspecialchars($heureFormatee) ?></strong>.
            </p>
        </div>

        <div class="gb-actions-group">
            <a href="/depart" class="gb-btn gb-btn-secondary">Retour aux départs</a>
            <a href="/depart/modification/<?= $idDepart ?>" class="gb-btn gb-btn-secondary">Modifier</a>
            <?php if ($idDepart > 0): ?>
                <a href="/reservation/depart/<?= $idDepart ?>" class="gb-btn gb-btn-primary">Réserver</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="gb-detail-grid">

        <section class="gb-card">
            <h2>Informations du départ</h2>
            <dl class="gb-detail-list">
                <div class="gb-detail-row">
                    <dt>Itinéraire</dt>
                    <dd><strong><?= htmlspecialchars($lieuDepart) ?> → <?= htmlspecialchars($lieuArrivee) ?></strong></dd>
                </div>
                <div class="gb-detail-row">
                    <dt>Véhicule</dt>
                    <dd><?= htmlspecialchars($vehicule) ?></dd>
                </div>
                <div class="gb-detail-row">
                    <dt>Catégorie</dt>
                    <dd><span class="gb-badge gb-badge-open"><?= htmlspecialchars($categorie) ?></span></dd>
                </div>
                <div class="gb-detail-row">
                    <dt>Date &amp; heure</dt>
                    <dd class="gb-mono"><?= htmlspecialchars($dateFormatee) ?> · <?= htmlspecialchars($heureFormatee) ?></dd>
                </div>
            </dl>
        </section>

        <section class="gb-card">
            <h2>Disponibilité &amp; tarif</h2>
            <dl class="gb-detail-list">
                <div class="gb-detail-row">
                    <dt>Places restantes</dt>
                    <dd class="gb-mono gb-strong">
                        <?php if ($placesRestantes !== null && $capacite !== null): ?>
                            <?= $placesRestantes ?> / <?= $capacite ?> places
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </dd>
                </div>
                <?php if ($placesReservees !== null): ?>
                    <div class="gb-detail-row">
                        <dt>Places réservées</dt>
                        <dd class="gb-mono"><?= $placesReservees ?></dd>
                    </div>
                <?php endif; ?>
                <div class="gb-detail-row">
                    <dt>Tarif unitaire</dt>
                    <dd class="gb-mono gb-price"><?= htmlspecialchars($montantPrix) ?></dd>
                </div>
            </dl>
        </section>

    </div>

</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>