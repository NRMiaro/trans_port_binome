<?php

$pageTitle = 'Itineraires servis';
require __DIR__ . '/../includes/header.php';

$liste_itineraire = $liste;

?>

<section>
    <h1>Liste des itineraire</h1>
    <?php foreach($liste_itineraire as $itineraire) {?>
        <p><a href="/depart/<?= $itineraire['id_itineraire']?>"><?= $itineraire['lieu_depart']?> -> <?= $itineraire['lieu_arrivee']?></a></p>
    <?php } ?>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>