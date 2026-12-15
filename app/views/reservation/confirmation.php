<?php

$pageTitle = 'Réservation confirmée';
$numReservation = (int) ($id_reservation ?? 0);

require __DIR__ . '/../includes/header.php';

?>

<section class="gb-page">

    <section class="gb-card gb-success-card">
        <span class="gb-badge gb-badge-open">Réservation enregistrée</span>

        <h1>Réservation effectuée</h1>
        <p class="gb-subtitle">
            Votre réservation a bien été enregistrée dans le système.
        </p>

        <dl class="gb-detail-list">
            <div class="gb-detail-row">
                <dt>Numéro de réservation</dt>
                <dd class="gb-mono gb-strong">#RES-<?= $numReservation ?></dd>
            </div>
            <?php if (isset($nombre_places)): ?>
                <div class="gb-detail-row">
                    <dt>Places réservées</dt>
                    <dd class="gb-mono"><?= (int) $nombre_places ?> place(s)</dd>
                </div>
            <?php endif; ?>
        </dl>

        <div class="gb-form-actions">
            <a href="/depart" class="gb-btn gb-btn-secondary">Voir les départs</a>
            <a href="/accueil" class="gb-btn gb-btn-primary">Retour à l'accueil</a>
        </div>
    </section>

</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>