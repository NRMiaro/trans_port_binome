<?php

$pageTitle = 'Départ enregistré';
require __DIR__ . '/../includes/header.php';

?>

<section class="gb-page">

    <section class="gb-card gb-success-card">
        <span class="gb-badge gb-badge-open">Départ planifié</span>

        <h1>Ajout réussi</h1>
        <p class="gb-subtitle">
            Le nouveau départ a bien été enregistré dans le planning et est désormais disponible pour le suivi et les réservations.
        </p>

        <div class="gb-form-actions">
            <a href="/depart/ajout" class="gb-btn gb-btn-secondary">
                Ajouter un autre départ
            </a>
            <a href="/depart" class="gb-btn gb-btn-primary">
                Voir les départs
            </a>
        </div>
    </section>

</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>