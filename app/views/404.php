<?php
$pageTitle = 'Page introuvable';
require __DIR__ . '/includes/header.php';
?>

<section class="not-found-page">

    <div class="not-found-content">

        <div class="not-found-illustration">
            <span>4</span>
            <div class="not-found-circle">!</div>
            <span>4</span>
        </div>

        <p class="eyebrow">ERREUR 404</p>

        <h1>Oups ! Page introuvable</h1>

        <p class="muted not-found-description">
            Désolé, la page que vous recherchez n'existe pas
            ou a été déplacée.
            Vérifiez l'adresse ou retournez à l'accueil.
        </p>

        <div class="not-found-actions">

            <a href="index.php" class="button button-primary">
                <span>⌂</span>
                Retour à l'accueil
            </a>

            <a href="javascript:history.back()" class="button button-secondary">
                Retour précédent
            </a>

        </div>

        <div class="not-found-footer">
            <span>Code d'erreur : 404</span>
        </div>

    </div>

</section>

<?php require __DIR__ . '/includes/footer.php'; ?>